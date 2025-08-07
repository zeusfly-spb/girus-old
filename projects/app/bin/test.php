<?php
require 'bot.php';



class TestBot extends Base_Bot{
	protected function run(){

		echo "test run\n";

		$types = [ServiceModel::TOUR, ServiceModel::EXCURSION];
		
		$m1 = $this->model()->service();
		$m2 = $this->model()->serviceSearch();
		
		foreach(['2021-02-01', null] as $date){
			foreach([null, 3, 4] as $target){
				foreach($types as $type){
					echo "\n============ $type/$target/$date ============\n";
					$opt = (object)[];
					if(! empty($date))
						$opt->sale = (object)['datemin' => $date];
					$opt->target = $target;
					$opt->limit = 2000;
					$opt->sort = 'price asc';
					$l1 = $m1->getSaleList($type, $opt);
					$l2 = $m2->getSaleList($type, $opt);
					$c1 = count($l1);
					$c2 = count($l2);
					echo "db $c1\n";
					echo "sp $c2\n";

					if(count($l1) != count($l2)){
						$cmp = function($a, $b){
							if($a->id < $b->id) return -1;
							if($a->id > $b->id) return +1;
							return 0;
						};
						usort($l1, $cmp);
						usort($l2, $cmp);

						echo "Error!!!!";
						//print_r($l1[0]);		print_r($l2[0]);
						$min = min($c1, $c2, 10);
						for($i = 0; $i < $min; $i++){
							echo implode(' ',[$i, $l1[$i]->id, $l2[$i]->id])."\n"; 
						}


						die;
					}
						
				}
			}
		}
	}
}

echo "test start\n";
$bot = new TestBot();
$bot->execute();
echo "test complete\n";
