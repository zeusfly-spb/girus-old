<?php
require 'bot.php';

$bootstrap->initMVC();

class MainBot extends Base_Bot{

	protected function run(){
		$this->log()->debug("botmain start");
		$this->botPayments();
		$this->botEvents();
		$this->botOrderStatus();
		$this->botCourse();
		$this->botServiceCounters();
		$this->log()->debug("botmain complete");
	}

	private function botServiceCounters() {
		$this->model()->service()->updateCounters();
	}

	private function botPayments(){
		$this->log()->debug("botPayments start...");
		$this->model()->payment()->botPayment(100, $this->log());
		$this->log()->debug("botPayments complete");
	}

	private function botEvents(){
		$this->model()->event()->processAllEvents($this->log());
	}

	private function botCourse(){
		$this->log()->debug("botCourse start ...");
		try{
			$this->model()->course()->loadAll();
			$this->log()->debug("botCourse complete. ");
		}catch(Exception $ex){
			$this->log()->err("botCourse failed");
			$this->log()->err($ex);
		}
	}

    // Проверка статуса заявок и выполнение различных действий в зависимости от статуса.
    private function botOrderStatus(){
        $this->botOrderExpired();
        $this->botOrderNotify();
    }

	// блокировка просроченных заявок
	private function botOrderExpired(){
		$this->log()->debug("botOrderExpired start ...");
		try{
			$model = $this->model()->order();
			$list  = $model->getExpiredOrders();
			$count = count($list);
			$this->log()->debug("botOrderExpired expired $count ...");
			foreach($list as $l){
                try{
                    $id = $l->id;
                    $this->log()->debug("botOrderExpired expire $id...");
                    $model->cancelExpired($id);
                    $this->log()->debug("botOrderExpired expire $id complete.");
                }catch(Exception $ex){
                    $this->log()->err("botOrderExpired expire $id failed");
                    $this->log()->err($ex);
                }
            }
			$this->log()->debug("botOrderExpired complete. ");
		}catch(Exception $ex){
			$this->log()->err("botOrderExpired failed");
			$this->log()->err($ex);
		}
	}

    // уведомление о приближении срока аннулирования заявки
    private function botOrderNotify(){
        $this->log()->debug("botOrderNotify start ...");
        try{
            $model = $this->model()->event();
            $list  = $this->model()->order()->getNearestAnnulOrders();
            $count = count($list);
            $this->log()->debug("botOrderNotify annul $count ...");
            foreach($list as $l){
                try{
                    $id = $l->id;
                    $this->log()->debug("botOrderNotify annul $id...");
                    if($model->addNewNotifyAnnulEvent($id))
                        $this->log()->debug("botOrderNotify annul $id complete.");
                    else
                        $this->log()->debug("botOrderNotify annul $id skip.");
                }catch(Exception $ex){
                    $this->log()->err("botOrderNotify annul $id failed");
                    $this->log()->err($ex);
                }
            }
            $this->log()->debug("botOrderNotify complete. ");
        }catch(Exception $ex){
            $this->log()->err("botOrderNotify failed");
            $this->log()->err($ex);
        }
    }

}

$bot = new MainBot();
$bot->execute();
