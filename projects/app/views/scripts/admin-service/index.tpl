<?php

$service = $this->service;

?><ol class="header">
	<li><?= ServiceModel::getTypeNames($service) ?></li>
</ol><?php

echo $this->serviceTable(false, $service,  $this->list, $this->count, $this->urlNext, $this->form, $this->showForm);
?>
<style>
.form-group-status,
.form-group-seller,
.form-group-target,
.form-group-town,
.form-group-food,
.form-group-star
{
	width: 25%;
	float: left;
	padding: 0 5px; 
}
.form-group-sort{
	width: 50%;
	float: left;
	padding: 0 5px; 
}


.status-create, 
.status-back{
	color:#31708f; 
}

.status-check{
	color:#a94442; 
}
.status-active{
	color:#3c763d;
}
.status-slock, 
.status-alock
{
	color: #8a6d3b; 
}
.status-stop{
	color: #777
}	
</style>
