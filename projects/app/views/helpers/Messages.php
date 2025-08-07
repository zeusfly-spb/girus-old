<?php

class Base_View_Helper_Messages extends Zend_View_Helper_Abstract{

	public function messages($isUser, $form, $sent, $list){
		$html = '<div class="messages clearfix">';
		$html .= '<h3>Переписка с '.($isUser ? 'администратором':'пользователем').':</h3>';
		$html .= $form;
		if($sent)
			$html .= '<p>Ваше сообщение отправлено.';

		if(! empty($list)){
			
			$list = $list;
			
			foreach($list as $l){
				$isAuthor = ($l->author == MsgModel::USER) == $isUser;

				if($l->author == MsgModel::USER)
					$sender = $isUser ? 'Я' : 'Пользователь';
				else
					$sender = $isUser ? 'Администратор' : 'Администратор ('.$l->_admin_name.')';
				$cls = ($l->author == MsgModel::USER) ? 'left' : 'right';
				$html .= '<div class="msg clearfix '.$cls.'">';
				$html .= '<div class="msg-header">';
				$html .= '<span class="msg-author">'.$sender.'</span>';
				$html .= '<span class="msg-time">'.$l->_ctime.'</span>';
				$html .= '</div>';
				$cls = '';
				if(! empty($l->sent)) 
					$cls = 'bg-warning';
				else if(empty($l->rtime) && ! $isAuthor) 
					$cls = 'bg-success';
				$html .= '<div class="msg-text '.$cls.'">'.$l->msg.'</div>';
				$html .= '</div>';
			}
			
			$html .= '<style>
				.messages{
					margin:20px 0;
				}
				.msg {
					margin-bottom: 20px;
				}
				.right .msg-header{
					text-align:right;
				}
				
				.msg-author{
					font-weight:bold;
				}
				.msg-time{
					color: #777;
					margin-left:10px;
				}
				.msg-text{
					white-space: pre-line;
					border: 1px solid #eee;
					border-radius: 4px;
					box-shadow: 0 1px 1px rgba(0,0,0,.05);
					padding: 15px;
					min-width:80%;
					max-width:600px;	
					margin: 0 0;
				} 
				.right .msg-text{
					float: right;
				}


			</style>';
		}
		$html .= '</div>';
		return $html;

	}

}



