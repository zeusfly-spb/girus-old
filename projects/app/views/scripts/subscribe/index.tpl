<?php
?><ol class="header">
	<li>Подписка</li>
</ol>
<p>Всего подписок: <?= count($this->list) ?></p>
<table class="table">
	<thead>
		<tr>
			<th>Имя</th>
			<th>Email</th>
			<th>Подписан</th>
		<tr>
	</thead>
	<tbody><?php
	foreach($this->list as $l){
		?><tr>
			<td><?= $l->name ?></td>
			<td><?= $l->email ?></td>
			<td><?= $l->_ctime ?></td>
		<tr><?php
	}
	?></tbody>
</table>
