<?php
/*
	Если в параметраъх ID тура, загружается и отображается этот тур
	Иначе показывается форма создания тура
	В форму передается тур

	Сейчас пока поступаем так.
	Будем создавать тур, потом редактивроать его же.
	Потом сделаем обход первого шага.



	<i class="fas fa-male"></i>
	<i class="fas fa-female"></i>
	<i class="fas fa-child"></i>
	<i class="fas fa-baby"></i>


*/
?>
<!--h1>Тест кабинета поставщика</h1-->


<br><br>
<div id="app" v-cloak>
	<div v-if="mode == 'init'" class="init">
		<p>Загрузка...
		<p><spinner/>
	</div>
	<div v-else-if="mode == 'error'">
		<div class="alert alert-danger text-center" role="alert">
			<strong>Ошибка!</strong>
			Сервис временно недоступен. 
			Попробуйте обновить страницу позже.
		</div>
	</div>
	<div v-else-if="mode == 'list'">
		<ol class="breadcrumb">
			<li><a href="#"><!-- /ru/seller/my -->Услуги</a></li>
			<li class="active">Тур</li>
		</ol>

		<bs-button @click="createService"><i class="fas fa-plus"></i> Добавить</bs-button>

		<table class="table table-hover small table-service">
		<thead>
			<tr>
				<th>Код</th>
				<th>Статус</th>
				<th>Описание</th>
			</tr>
		</thead>
		<tbody title="Открыть">
			<tr v-for="(s, i) in list" :key="s.id" @click="editService(s.id)">
				<td>{{s.id}}</td>
				<td>{{getServiceStatus(s)}}</td>
				<td>
					<div class="title">{{getServiceTagret(s)}}, {{getServiceDuration(s)}}</div>
					<div>Откуда: {{getServiceTown(s)}}</div>
					<div v-if="s.name">{{s.name}}</div>
					<div>Продажа за {{s.pay_days}} сут, авторелиз за {{s.stop_days}} сут</div>
				</td>
			</tr>
		</tbody>
		</table>
	</div>
	<div v-else-if="mode == 'add'">
		<ol class="breadcrumb">
			<li><a href="#"><!-- /ru/seller/my -->Услуги</a></li>
			<li><a href="#" @click.prevent="listService">Тур</a></li>
			<li class="active">Добавить</li>
		</ol>

		<tour-info-form :value="service.info" :lang="service.lang" service_type="tour"
			v-on:service-created="serviceCreated" key="create">
		</tour-info-form>

	</div>


	<template v-else>
		<ol class="breadcrumb">
			<li><a href="#"><!-- /ru/seller/my -->Услуги</a></li>
			<li><a href="#" @click.prevent="listService">Тур</a></li>
			<li class="active">Тур № {{service.id}}</li>
		</ol>

		<div class="card">
			<h3>Информация о туре</h3>
			<tour-info-form 
				:value="service.info"   :lang="service.lang" service_type="tour"
				:service_id="service.id" key="edit" >
			</tour-info-form>
		</div>
		
			
		<div class="card">
			<h3>Описание</h3>
			<tour-description-form 
				:value="service.description"  :lang="service.lang"
				:service_id="service.id" >
			</tour-description-form>
		</div>
		

		<tour-images-form v-model="service.images"  :service_id="service.id">
		</tour-images-form>
		
		<tour-offers v-model="service.offers" :lang="service.lang" :service_id="service.id">
		</tour-offers>
	</template>
</div>
<style>

	.breadcrumb{
		margin-bottom: 10px;
		padding-left: 0;
		background: none;
		font-size: 22px;
	}

	[v-cloak]{display: none;}
	.init{
		text-align: center;
		margin: 50px;
	}
	.alert{
		margin:  20px 0;
	}
	.card{
		margin-bottom: 30px;
		padding: 20px;
		border-radius: 5px;
		box-shadow: 3px 3px 15px rgba(0,0,0,.2);
	}
	.card  h3{
		margin-top:0;
	}

	.table-service{
		margin: 20px 0;
	}

	table.table-service>thead>tr>th{
		border-bottom: none;
	}

	.table-service tbody {
		cursor: pointer;
	}
	.table-service  .title{
		font-weight: 700;
	}


	ul.nav-tabs > li{
		cursor: pointer;
	}
</style>




<script src="https://unpkg.com/vue"></script>
<script src="https://unpkg.com/http-vue-loader"></script>
<script type="text/javascript" src="/js/ckeditor/ckeditor.js"></script>

<script src="/js/v2/api.js"></script>
<script src="/js/v2/input.js"></script>
<script src="/js/v2/date.js"></script>
<link href="/js/v2/input.css" rel=stylesheet> 
<script src="/js/v2/app.js"></script>

<script>

</script>