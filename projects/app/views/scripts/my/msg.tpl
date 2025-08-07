<?php
$type = $this->userType;
echo $this->myMenu($type, $type.'_msg');

echo '<div class="messages">';
echo $this->form;
if(! empty($this->list)){
	foreach($this->list as $l){
		$isUser = ($l->author == MsgModel::USER) ;

		$sender = $isUser ?  L('my-msg-self'):  L('my-msg-admin');
		$cls = empty($l->rtime) && ! $isUser ? 'bg-success' : '';
		echo '<div class="msg '.$cls.'" data-msg="'.$l->id.'">';
			echo '<div class="msg-header">';
				echo '<span class="msg-author">'.$sender.'</span>, ';
				echo '<span class="msg-time">'.$l->_ctime.'</span>';
			echo '</div>';
			echo '<div class="msg-text">'.$l->msg.'</div>';
		echo '</div>';
	}
}
echo '</div>';	
?><script><?php $this->jsStart(); ?>

$(function(){
	var sent = location.hash.substring(1);
	if(sent != ''){
		$('[data-msg="'+sent+'"]').addClass('bg-warning')
		location.hash = '';
	}
	var read = '<?php echo $this->msgRead; ?>';
	if(read != '') $.get(read);

})

<?php $this->jsEnd(); ?></script>


<style>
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
	

</style><?php

