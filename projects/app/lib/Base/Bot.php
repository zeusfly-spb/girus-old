<?php

abstract class Base_Bot{

	private $pidfile;
	private $lock;

	private $config;
	private $model;

	protected abstract function run();

	public final function execute(){
		try{
			
			if(! $this->lockPid())
				return false;
			$this->log()->info("===== START =====");
			$this->run();
			$this->log()->info("===== COMPLETE =====");
			return true;
		}catch(Exception $ex){
			$this->log()->err("===== ERROR =====");
			$this->log()->err($ex);
            Base_SentryLog::log($ex);
            echo $ex;
		}finally{
			$this->unlockPid();
		}
		return false;
	}
	

	protected function config(){
		if(empty($this->config))
			$this->config = Zend_Registry::get('config');
		return $this->config;
	}

    /**
     * @return Model
     */
	protected function model(){
		if(empty($this->model))
			$this->model = Model::getInstance();
		return $this->model;
	}

	private $logger;
	protected function log(){
		if(empty($this->logger)){
			$path = $this->config()->path->logs.get_class($this).'.log';
			$this->logger = new Zend_Log(new Zend_Log_Writer_Stream($path));
		}
		return $this->logger;
	}	
	


	private function lockPid(){
		$path = $this->config()->path->tmp;
		$this->pidfile = $path . get_class($this) . '.pid';
		$file = $this->pidfile;
		echo "lock  $file\n";
		umask(0);
		$lock = fopen($file, 'a+');
		if(! $lock)
			throw new Exception("Can't open pidfile: $file");
		if(! flock($lock, LOCK_EX | LOCK_NB , $eWouldBlock ) || $eWouldBlock ){
			fclose($lock);
			return false;
		}
		if(! ftruncate($lock, 0))
			throw new Exception("Truncate pidfile failed: $file");
		if(! fwrite($lock, getmygid()))
			throw new Exception("Write pidfile failed: $file");
		if(!fflush($lock)) 
			throw new Exception("Flush pidfile failed: $file");
		$this->lock = $lock;
		return true;
	}
	private function unlockPid(){
		if($this->lock){
			flock($this->lock, LOCK_UN);
			fclose($this->lock);
			unlink($this->pidfile);
			$this->lock = null;
		}
	}

	final function __destruct(){
		$this->unlockPid();
	}
	



}