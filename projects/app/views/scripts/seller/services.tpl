<?php
LS('my-services');
echo $this->myMenu(UserModel::SELLER, 'seller_services');

echo $this->sellerHeader([
	LS('my-services-header') => '',
]);

echo $this->render('seller/services-report.tpl');	






?><style>
h3{
	font-size: 24px;
	font-weight: 400;
	margin: 30px 0 30px;
}
.table-services th{
	font-weight: normal; 
}

.table-services th.bold{
	font-weight: bold; 
}
.table-services td{
	text-align: center;
}
.table-orders{

}
</style>