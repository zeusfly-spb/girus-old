<?php
require 'bot.php';
/**
Загрузка списка отелей в таблицу mysql из скачанного файла.
Таблица используется как key-val хранилище
Данных очень много, более миллиона записей.
Два вида файла - полный и инкремент

Загрузка полного файла 
- парсим файл, преобразуем в txt
- создаем пустую копию таблицы, заливка данных LOAD DATA INFILE INSERT INTO
- в транзакции переименовываем текущую таблицу в старую, новую в текущую
- удаляем старую таблицу

Загрузка инкрементного файла:
- парсим файл, преобразуем в txt
- удаленные отели удаляем сразу же
- в файл помещаем только обновленные записи
- заливаем обновления данных LOAD DATA INFILE REPLACE INTO

Таблица с данными
CREATE TABLE `etg_hotel` (
  `id` varchar(256) CHARACTER SET latin1 NOT NULL,
  `data` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 

Таблица с текущим состоянием процесса загрузки, 
- данные о последней попыкте, в тч ошибочной,
- данные о послдедней успешной попытке






drop table etg_load;


CREATE TABLE `etg_load` (
  `task` varchar(64) NOT NULL,
  `status` enum('progress','complete','error') NOT NULL,
  `stime` datetime NOT NULL,
  `etime` datetime DEFAULT NULL,
  `debug` text,
  PRIMARY KEY (`task`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;




*/

class EtgBot extends Base_Bot{


	
	private $api;
	private function api(){
		if(empty($this->api))
			$this->api = new EtgApi();
		return $this->api;
	}
	private function db(){
		return $this->model()->db();
	}
	private function now(){
		return date('Y-m-d H:i:s');
	}
	private function debug($msg){
		$this->log()->debug($msg);
		echo "$msg\n";
	}
	private function check($crit, $error = 'assertion failed'){
		if(! $crit) throw new Exception($error);
	}
	private $lang = 'ru';


	protected function run(){
		$this->debug("etg load start");
		// 'region',  endpoint_not_found
		$type = 'hotel';
		//$inc = $type == 'hotel' ? $this->isCanHotelIncrement() : false;
		$inc = false;
		$this->debug("process $type ".($inc ? 'inc' : 'full'));
		$this->logStart($type, $inc);		
		try{
			$stat = $this->process($type, $inc);
			$this->logComplete($type, $inc, $stat);		
			$this->debug("process complete");
		}catch(Exception $ex){
			$this->logError($type, $inc, $ex);
			$this->debug("process failed: $ex");
		}
	}

	private function getTmpDir(){
		return $this->config()->path->tmp;
	}
	private function getDbloadDir(){
		return '/var/db/mysql_secure/';
	}

	private function process($type, $inc){
		$zstFile = $this->getTmpDir().'etg.zst';
		//$txtFile = $this->getDbloadDir().'etg.txt';
		$txtFile = $this->getTmpDir().'etg.txt';
		$this->cleanFiles([$zstFile, $txtFile]);
		try{
			
			$downloadTime = time();
			$this->debug("get source url ...");

			$api = $this->api();
			if($type == 'hotel')
				$url = $api->getHotelDump($inc, $this->lang);
			else 
				$url = $api->getRegionDump($this->lang);
			$this->debug("url: $url");
			$this->debug("download to zst $zstFile...");
			$api->downloadFile($url , $zstFile);
			$downloadTime = time() - $downloadTime;
			$this->debug("download complete, $downloadTime sec.");
					

			$parseTime = time();
			$this->debug("parse zst to $txtFile...");
			$stat = $this->parseFile($type, $zstFile, $txtFile, $inc);
			$parseTime = time() - $parseTime;
			$this->debug("parse complete, $parseTime sec.");
			$this->debug($stat);
			unlink($zstFile);
			
			$dbloadTime = time();
			$table = 'etg_'.$type;
			$this->debug("dbload $table from $txtFile...");
			$this->dbload($table, $txtFile, $inc);
			$dbloadTime = time() - $dbloadTime;
			$this->debug("dbload $table complete, $dbloadTime sec.");
			return $stat .
				"\ndownload time: ".$downloadTime.
				"\nprepare time: ".$parseTime.
				"\ndbload time: ".$dbloadTime;
		}finally{
			$this->cleanFiles([$zstFile, $txtFile]);
		}
	}

	private function cleanFiles($files){
		foreach ($files as $file)
			if(file_exists($file))
				try{
					unlink($file);
				}catch(Exception $ignore){
				}
	}
	private function sqlLoadDataInfile($table, $file){
		return "LOAD DATA LOCAL INFILE '$file' REPLACE INTO TABLE $table  CHARACTER SET utf8mb4";
		//return "LOAD DATA INFILE '$file' REPLACE INTO TABLE $table  CHARACTER SET utf8mb4";
	}

	private function dbload($table, $txtFile, $inc){
		$db = $this->db();
		if($inc){
			$db->query($this->sqlLoadDataInfile($table, $txtFile));
			return;
		}
		$ntable = $table . '_new';
		$otable = $table . '_old';
		$this->debug("drop if exists $ntable ...");
		$db->query("DROP TABLE IF EXISTS $ntable");
		$this->debug("create empty $ntable ...");
		$db->query("CREATE TABLE $ntable LIKE etg_hotel");
		try{
			$this->debug("load into $ntable ...");
			$db->query($this->sqlLoadDataInfile($ntable, $txtFile));
			$this->debug("load into $ntable complete.");
			$db->beginTransaction();	
			try{
				$this->debug("alter $table -> $otable");
				$db->query("ALTER TABLE $table RENAME TO $otable");
				$this->debug("alter $ntable -> $table");
				$db->query("ALTER TABLE $ntable RENAME TO $table");
				$this->debug("commit...");
				$db->commit();
				$this->debug("committed.");
			}catch(Exception $ex){
				$this->debug("failed, rollback...");
				$db->rollBack();
				throw $ex;
			}finally{
				$this->debug("drop $otable...");
				$db->query("DROP TABLE IF EXISTS $otable");
			}
		}finally{
			$this->debug("drop $ntable...");
			$db->query("DROP TABLE IF EXISTS  $ntable");
		}
	}

	private function parseFile($type, $zstFile, $txtFile, $inc){
		if(file_exists($txtFile))
			unlink($txtFile);
		$db = $this->model()->db();
		$txt = fopen($txtFile, 'w');
		$this->check($txt);
		try{
			$zst = popen("zstdcat $zstFile", "r");
			$this->check($zst);
			try{
				return $this-> _parseFile($type, $zst, $txt, $inc);
			}finally{
				fclose($zst);
			}
		}finally{
			fclose($txt);
		}
	}

	private function _parseFile($type, $zst, $txt, $inc){
		$db = $this->db();
		$total = 0;
		$stat = (object)[
			'total' => 0,
			'updated' => 0,
			'deleted' => 0,
			'invalid' => 0,
			'skipped' => 0,
		];
		
		while(($line = fgets($zst)) !== false) {
			$stat->total++;	
			
			if(($stat->total % 10000) == 0)
				echo "parse $stat->total ...\n";
			$line = trim($line);
			$obj = $this->parseLine($line);
			if($obj === null){
				$stat->skipped++;
				continue;
			}
			if(is_string($obj)){
				$this->debug($stat->total.": error: $obj");
				$stat->invalid++;
				continue;
			}
			if(empty($obj->deleted)){
				$id = $obj->id;
				$data = preg_replace("/\\\\/", "\\\\\\\\", $line);;
				//$data = preg_replace('/\\/', '\\\\', $line); 
				fwrite($txt, "$id\t$data\n");
				$stat->updated++;
			}else{
				if(! $inc){
					$this->debug($stat->total."deleted row in full file???");
					$stat->invalid++;
					continue;
				}
				$id = $db->quote($obj->id);
				$db->query("delete from etg_hotel where id = $id");	
				$stat->deleted++;
			}
			//if($stat->total > 100000) break;
		}
		return "total rows:   " . $stat->total .
				"\nupdated rows: " . $stat->updated .
				"\ndeleted rows: " . $stat->deleted .
				"\nskipped rows: " . $stat->skipped .
				"\ninvalid rows: " . $stat->invalid;
	}
	
	

	private function parseLine($line){
		if(empty($line))
			return "empty line";
		$obj = json_decode($line);
		if($obj === null)
			return "can't parse json";
		if(empty($obj->region->country_code))
			return "empty country_code";
		if($obj->region->country_code != 'RU')
			return null;
		if(empty($obj->id))
			return "empty id";
		if(strlen($obj->id) > 256)
			return"id too big\n";
		return $obj;
	}



	/* 
	Инкремент можно грузить, пока есть успешнеая полная загрузка не старше суток
	*/
	private function isCanHotelIncrement(){
		$r = $this->db()
			->select()
			->from('etg_load', ['time'=>'UNIX_TIMESTAMP(stime)'])
			->where("task='hotel_full_ok'")
			->where("status='complete'")
			->query()
			->fetch(Zend_Db::FETCH_OBJ);
		if(empty($r)) return false;
		return $r->time + 60*60*24 > time();
	}

	private function getTaskName($type, $inc){
		return $type.'_'.($inc ? 'inc' : 'full');
	}


	private function logStart($type, $inc){
		$task = $this->getTaskName($type, $inc).'_last';
		$this->replace('etg_load', [
			'task' => $task,
			'status'=>'progress', 
			'stime' => $this->now()
		]);
	}
	
	private function logError($type, $inc, $ex){
		$this->logDone($type, $inc, 'error', "$ex");
	}
	private function logComplete($type, $inc, $debug){
		$this->logDone($type, $inc, 'complete', $debug);
		$task = $this->getTaskName($type, $inc);
		$task_last = $task.'_last';
		$task_ok = $task.'_ok';
		$sql = "replace into etg_load (task, status, stime, etime, debug)".
			"select '$task_ok', status, stime, etime, debug ".
			"from etg_load  where task = '$task_last'";
		$this->db()->query($sql);
	}

	private function logDone($type, $inc, $status, $debug){
		$task = $this->getTaskName($type, $inc).'_last';
		$data = [
			'status'=>$status, 
			'etime' => $this->now(),
			'debug' => $debug
		];
		$this->db()->update('etg_load', $data, "task='$task'");
	}


	private function replace($table, $data){
		$db = $this->db();
		$keys = [];
		$vals = [];
		foreach($data as $k => $v){
			$keys[] = $k;
			$vals[] = $v === null ? 'null' : $db->quote($v);
		}
		$sql = "replace into $table(".implode(',', $keys).')values('.implode(',', $vals).')';
		$db->query($sql);
	}
	

}

$bot = new EtgBot();
$bot->execute();

