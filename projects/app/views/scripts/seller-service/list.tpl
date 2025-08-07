<?php
L('my');
echo $this->myMenu(UserModel::SELLER, 'seller_services');
$service = $this->service;
echo $this->sellerHeader([
	LS('my-services-header') => $this->url([], 'seller_services'),
	LS('my-services-type-'.$service) => '',
]);

echo $this->serviceTable(true, $service, $this->list, $this->count, $this->urlNext, $this->form, $this->showForm);

?><style type="text/css">
.form-group-status,

.form-group-target,
.form-group-town,
.form-group-food,
.form-group-star,
.form-group-sort
{
	width: 33%;
	float: left;
	padding: 0 5px; 
}

</style>