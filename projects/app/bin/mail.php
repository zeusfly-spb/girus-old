<?php
require 'bot.php';

class MailBot extends Base_Bot {

    // макс количество попыток отправки одного письма
    const EMAIL_MAX_REPEAT = 3;
    // по скольку сообщений рассылать за один запуск
    const EMAIL_MAX_MESSAGES = 100;
    // через какой срок удалять обработанные сообщения (сутки)
    const EMAIL_MAX_DAYS = 7;

    protected function run(){
		$this->botEmail();
        //$this->botTestEmail();
    }

    /** Рассылка почты */
    private function botEmail(){
        $this->log()->debug("botEmail start....");
        $transport = $this->getEmailTransport();
        $this->log()->debug("botEmail send all...");
        $model = $this->model()->email();
        $id = 0;
        for($i = 0; $i < self::EMAIL_MAX_MESSAGES; $i++){
            $msg = $model->getQueueMessage(self::EMAIL_MAX_REPEAT, $id);
            if($msg == null)
                break;

            $id = $msg->id;
            try{
                $this->log()->debug("botEmail send $id...");
                $msg = json_decode($msg->msg);
                $mail = $this->createEmail($msg);
                $isBlack = ! is_array($msg->to) && preg_match('/^(client|seller|partner)\d+@mail\.ru/', $msg->to);
                if($isBlack || Base_Talk::isTestServer()){
                    $this->log()->debug("botEmail skip black or testServer ".json_encode($msg->to)."...");
                }else{
                    $this->log()->debug("botEmail send to ".json_encode($msg->to)."...");
                    $mail->send($transport);
                }
                $model->setSent($id);
                $this->log()->debug("botEmail send $id ok");
            }catch(Exception $ex){
                $model->setFail($id, $ex);
                $this->log()->debug("botEmail send $id failed");
                $this->log()->err($ex);
            }
        }

        $this->log()->debug("botEmail clean old...");
        $model->deleteOld(self::EMAIL_MAX_DAYS);
        $this->log()->debug("botEmail complete");
    }

    private $email_transport;
    private function getEmailTransport(){
        if(! $this->email_transport){
            $conf = $this->config()->smtp;
            $options = [];
            if ($conf->port) {
                $options['port'] = $conf->port;
            }
            if ($conf->auth) {
                $options['auth'] = $conf->auth;
            }
            if ($conf->username) {
                $options['username'] = $conf->username;
            }
            if ($conf->password) {
                $options['password'] = $conf->password;
            }
            $this->email_transport = new Zend_Mail_Transport_Smtp($conf->host, $options);
        }
        return $this->email_transport;
    }

    private function createEmail($msg){
        $mail = new Zend_Mail('UTF-8');
        $mail->setHeaderEncoding(Zend_Mime::ENCODING_BASE64);
        $mail->setFrom($msg->from);
        $to = is_array($msg->to) ? $msg->to : [$msg->to];
        foreach($to as $addr)
            $mail->addTo($addr);
        if(! empty($msg->replay))
            $mail->setReplyTo($msg->replay);
        $mail->setSubject($msg->subject);
        if(isset($msg->text))
            $mail->setBodyText($msg->text);
        else if(isset($msg->html))
            $mail->setBodyHTML($msg->html);
        else
            throw new Exception("Required body: text or html");
        return $mail;
    }

    /** Тест почты */
    private function botTestEmail(){
        echo "send test start...\n";
        $mail = $this->createEmail((object)[
            "from" => "robot@j-vista.ru",
            "to" => "getinruss@mail.ru",
            "subject" => "Тестовое сообщение",
            "text" => "Здравствуйте, Тест!\n".date("Y-m-d H:i:s")."\n"
        ]);
        $transport = $this->getEmailTransport();
        $mail->send($transport);
        echo "send test email complete.\n";
    }

}

$bot = new MailBot();
$bot->execute();
