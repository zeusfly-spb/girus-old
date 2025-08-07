<?php

?><div style="padding: 40px;text-align: center;"><?php
if($this->url){
	?><a href="<?= $this->url ?>">
		Перейти на сайт платежной системы
	</a><?php
}else if($this->html){
	echo $this->html;
}else{
	?><div class="alert alert-danger" role="alert">
		Извините, сервис временно недоступен.
	</div><?php
}
?></div><?php
