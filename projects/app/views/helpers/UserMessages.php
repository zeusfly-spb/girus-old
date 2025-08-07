<?php

class Base_View_Helper_UserMessages extends Zend_View_Helper_Abstract{



	public function userMessages($form, $list){
		$html = '<div class="messages clearfix">';
		$html .= '<h3>Переписка с администратором:</h3>';
		$html .= $form;
		if(! empty($list)){
			foreach($list as $l){
				$isUser = ($l->author == MsgModel::USER) ;

				$sender = $isUser ? 'Я' : 'Администратор';
				$cls = empty($l->rtime) && ! $isUser ? 'bg-success' : '';
				$html .= '<div class="msg '.$cls.'" data-msg="'.$l->id.'">';
					$html .= '<div class="msg-header">';
						$html .= '<span class="msg-author">'.$sender.'</span>, ';
						$html .= '<span class="msg-time">'.$l->_ctime.'</span>';
					$html .= '</div>';
					$html .= '<div class="msg-text">'.$l->msg.'</div>';
				$html .= '</div>';
			}
			
			$html .= '<style>
				.messages{
					margin:20px 0;
				}
				.msg{
					border-top: 1px solid #eee;
					padding: 10px;
					margin-top: 20px;
				}
				
				.msg-header{
					color: #777;
				}
				.msg-author{
					font-weight:bold;
				}
				.msg-time{
				}
				.msg-text{
					white-space: pre-line;
				} 
				

			</style>';

			$this->view->jsStart(); ?>
			$(function(){
				var sent = location.hash.substring(1);
				if(sent != ''){
					$('[data-msg="'+sent+'"]').addClass('bg-warning')
					location.hash = '';
				}
			})
			<?php $this->view->jsEnd();

		}
		$html .= '</div>';
		return $html;

	}

}



