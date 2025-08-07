<?php
require 'bot.php';

$bootstrap->initMVC();

class ResizeBot extends Base_Bot {

    const LIMIT = 1000;

	protected function run() {
		$this->log()->debug("botResize start");
        try {
            $media = $this->model()->media();
            $offset = 0;
            while (true) {
                $list = $media->getResizable(self::LIMIT, $offset);
                $count = count($list);
                if (! $count) {
                    break;
                }
                $this->log()->debug("botResize $count ...");
                foreach ($list as $l) {
                    try {
                        $this->log()->debug("botResize {$l->name} start");
                        $media->resize($l);
                        $this->log()->debug("botResize {$l->name} complete");
                    } catch (Exception $ex) {
                        $this->log()->err("botResize {$l->name} failed");
                        $this->log()->err($ex);
                    }
                }
                $offset += $count;
            }
            $this->log()->debug("botResize complete");
        } catch(Exception $ex) {
            $this->log()->err("botResize failed");
            $this->log()->err($ex);
        }
	}

}

$bot = new ResizeBot();
$bot->execute();
