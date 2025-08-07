<ol class="header">
  <li><a href="<?php echo $this->url([], 'admin_admin'); ?>">Сотрудники</a></li>
  <li><?php echo $this->item->login; ?></li>
</ol><?php 

$item = $this->item;
if(! $item->status){
	?><div class="alert alert-danger" role="alert">
		Внимание! Доступ пользователя в кабинет администратора заблокирован!<br>
		Чтобы восстановить доступ, установить флажок "Включить доступ"

	</div><?php
}else if($item->passwdstart){
	?><div class="alert alert-info" role="alert">
		Необходимо сообщить пользователю данные для входа в кабинет администратора:
		<nobr>	
			логин: <code><?php echo $item->login; ?></code>
			пароль: <code><?php echo $item->passwdstart; ?></code>
		</nobr>	
		<p>При первом входе пользователь изменит пароль на новый.

	</div><?php
}else if($item->ecount){
	$count = Base_Talk::talkNumber(4, 'раз', 'раза', 'раз');
	?><div class="alert alert-danger" role="alert">
		Внимание! Пользователь <?php echo $count; ?> неправильно ввел пароль при входе,
		последняя ошибка <?php echo $item->_ltime; ?></code>
	</div><?php
}else{
	?><div class="alert alert-success" role="alert">
		Пользователь входил  в кабинет администратора <?php echo $item->_ltime; ?></code>
	</div><?php
}

echo $this->form; 

if(empty($item->passwdstart)){
	?>
	<p>Если пользователь забыл свой пароль, Вы можете создать ему новый пароль, нажав кнопку:
	<p><a class="btn-primary btn" href="<?php echo $this->url(['id'=>$item->id], 'admin_admin_reset'); ?>">Сбросить пароль</a>
	<?php
}
?>
<style>
code{
	color: #000;
}
</style>