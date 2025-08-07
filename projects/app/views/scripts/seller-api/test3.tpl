<?php


?>

<div id="app" v-cloak>
	<dict-state></dict-state>
	<breadcrumbs></breadcrumbs>
	<router-view v-if="ready"></router-view>
</div>

<style>
[v-cloak]{display: none;}
.breadcrumb{
	margin-bottom: 10px;
	padding-left: 0;
	background: none;
	font-size: 22px;
}
.breadcrumb a{
	text-decoration: none!important;
}
.dict-state{
	position: fixed;
	left: 0; right: 0;
	top: 0; bottom: 0;
	Wcursor: wait;
}
.dict-state .overlay{
	position: absolute;
	width: 100%;height: 100%;
	background: rgba(255, 255, 255, 0.7);
}
.dict-state .content{
	position: fixed;
	top: 30%; left: 50%;
	margin-top: -50px;
	margin-left: -200px;
	width: 400px;
	text-align: center;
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


</style>
<link href="/js/v2/input.css" rel=stylesheet> 

<script src="/js/v2/polyfill.js"></script>
<script src="https://unpkg.com/vue"></script>
<script src="https://unpkg.com/http-vue-loader"></script>
<script src="https://unpkg.com/vue-router/dist/vue-router.js"></script>
<script type="text/javascript" src="/js/ckeditor/ckeditor.js"></script>
<script src="/js/v2/input.js"></script>
<script src="/js/v2/date.js"></script>
<script src="/js/v2/api.js"></script>

<script>
var log = console.log


/** Главная страница **/
var Index = { 
	template: '<div>'+
		'Главная:'+
		'<ul>'+
			'<li v-for="item in $model.dict.type">'+
				'<router-link :to="{name: item.id}">'+
					'{{ item.title.many }}'+
				'</router-link>'+
			'</li>'+
		'</ul>'+
	'</div>' 
}
/** Список услуг **/
var ServiceRow = {
	props:['service'], 
	methods:{
		param: function(name){
			var id =  this.service[name]
			return this.$model.dict[name].search(id).name
		},
	},
	computed:{
		status: function(name){
			return this.param('status')
		},
		town: function(name){
			return this.param('town')
		},
		target: function(name){
			return this.param('target')
		},
		duration: function(){
			return util.talk(this.service.duration, 'ночь','ночи','ночей')
		},
		
	},
	template: 
	'<tr @click="$emit(\'click\')">'+
		'<td>{{service.id}}</td>'+
		'<td>{{status}}</td>'+
		'<td>'+
			'<div class="title">{{target}}, {{duration}}</div>'+
			'<div>Откуда: {{town}}</div>'+
			'<div v-if="service.name">{{service.name}}</div>'+
			'<div>'+
				'Продажа за {{service.pay_days}} сут, '+
				'авторелиз за {{service.stop_days}} сут'+
			'</div>'+
		'</td>'+
	'</tr>'
}

var ServiceList = { 
	props:['type'],
	components:{
		'service-row': ServiceRow
	},
	data: function(){
		return {list: null}
	},
	methods: {
		addService: function(){
			this.$router.push(this.type+'/add')
		},
		editService: function(id){
			this.$router.push(this.type+'/' + id)
		},
	},
	beforeMount: function(){
		this.$model.getServiceList(this.type)
		.then(res => {this.list = res})
	},
	template: '<div>'+
		'<bs-button @click="addService"><icon-plus />  Добавить</bs-button>' +

		'<table class="table table-hover small table-service">'+
		'<thead>'+
			'<tr>'+
				'<th>Код</th>'+
				'<th>Статус</th>'+
				'<th>Описание</th>'+
			'</tr>'+
		'</thead>'+
		'<tbody title="Открыть">'+
			'<service-row v-for="(s, i) in list" :key="s.id" '+
				' :service="s" @click="editService(s.id)" >'+
			'</service-row>'+
		'</tbody>'+
		'</table>'+
	'</div>' 
}

/** Создание услуги **/
var ServiceAdd = { 
	
	components:{
		'params': httpVueLoader('/js/v2/tour-info-params.vue'),
	},
	props: ['type'],
	data: function(){
		log('type', this.type)
		return {
			lang: ['ru'],
			loading: false,	
			error: null
		}
	},
	computed: {
		hasEng: function(){
			return this.lang.indexOf('en') >= 0
		},
	},
	methods:{
		dictLangs: function(){
			return this.$model.dict.lang
		},
		save: function(){
			try{
				this.error = null
				if(this.lang.length < 1)
					throw new Error('Необходимо указать как минимум один язык')	
				var info = this.$refs.params.getData();
				this.loading = true;
				this.$model.addService(this.type, this.lang, info)
				.then(r => {
					this.loading = false
					this.serviceCreated(r.id)
				})
				.catch(e => {
					this.loading = false
					console.error(e)
					alert(e)
				});

			}catch(e){
				this.error = e.message
				log(e)
			}
		},
		serviceCreated: function(id){
			this.$router.push('/'+this.type+'/' + id)
		}
	},
	template: 
	'<div>'+
		'<div class="form-group">'+
			'<label>Языковые версии сайта, на которых будут размещена услуга:</label>'+
			'<div>'+
				'<label class="checkbox-inline" v-for="l in dictLangs()" :key="l.id">'+
					'<input type="checkbox" :value="l.id" v-model="lang"> '+
					'{{ l.name }}'+
				'</label> '+
			'</div>'+
			'<div class="help-block" v-if="hasEng">'+
				'* При выборе английского языка услуга автоматически '+
				'публикуется на всех иностранных языках'+
			'</div>'+
		'</div>	'+
		'<params :value="{}" type="tour" ref="params"></params>'+
		'<div class="form-group text-center">'+
			'<div v-if="error" class="text-danger">{{error}}</div>'+
			'<spinner v-if="loading"></spinner>'+
			'<button v-else class="btn btn-primary" v-on:click="save">'+
				'Добавить'+
			'</button>'+
		'</div>'+

	'</div>' 
}

var ServiceEdit = { 
	components: {
		'params': httpVueLoader('/js/v2/tour-info-params.vue'),
		'tour-description-form': httpVueLoader('/js/v2/tour-description-form.vue'),
		'tour-images-form':httpVueLoader('/js/v2/tour-img-form.vue'),
		'tour-offers': httpVueLoader('/js/v2/tour-offers-form.vue'),
	},
	props: ['type', 'id'],
	data: function(){
		log('type', this.type)
		log('id', this.id)
		return {
			loading: false,	
			error: null, 
			service: null,
		}
	},
	beforeMount: function (){
		this.$model.getService(this.id, this.type)
		.then(res => {
			log(res.info);
			this.service = res


		})
	},

	computed: {
		langInfo: function(){
			var list = [], en = false, foreign = false	
			var dictLang = this.$model.dict.lang
			var thisLang = this.service.lang
			log("LANGINFO", JSON.stringify(thisLang))
			for(var i = 0; i < dictLang.length; i++){
				var lang = dictLang[i]
				if(thisLang.indexOf(lang.id) >= 0){
					log("found:",  lang.id)
					list.push(lang.name)
					if(lang.id == 'en')
						en = true;
				}else{
					log("notfound:",  lang.id)
					if(lang.id != 'ru')
						foreign = true
				}
			}
			if(en && foreign)
				list.push('остальные иностранные языки (тексты и цены для английского)')
			return list.join(", ")
		},

	},
	/*
	watch: {
		$route(to, from) {
			log("TOUR id changed!!!!")
		}
	},
	*/
	methods:{
		save: function(){
			try{
				this.error = null
				var info = this.$refs.params.getData();
				this.loading = true;
				this.$model.saveServiceInfo(this.id, info)
				.then(r => {
					this.loading = false
				})
				.catch(e => {
					alert(e)
					this.loading = false
				});

			}catch(e){
				this.error = e.message
				log(e)
			}
		},
	},
	template: '<div >'+
		'<template v-if="service">'+

			'<div class="form-group">'+
				'<label style="display:inline-block">'+
					'Языковые версии сайта:'+
				'</label>'+
				'<span class="text-info" style="padding-left:20px">{{ langInfo }}</span>'+
			'</div>'+




			'<params :value="service.info" type="tour" ref="params"></params>'+
			'<div class="form-group text-center">'+
				'<div v-if="error" class="text-danger">{{error}}</div>'+
				'<spinner v-if="loading"></spinner>'+
				'<button v-else class="btn btn-primary" v-on:click="save">'+
					'Сохранить'+
				'</button>'+
			'</div>'+


			'<div class="card">'+
				'<h3>Описание</h3>'+
				'<tour-description-form '+
					':value="service.description"  :lang="service.lang"'+
					':service_id="service.id" >'+
				'</tour-description-form>'+
			'</div>'+

			'<tour-images-form v-model="service.images"  :service_id="service.id">'+
			'</tour-images-form>'+

			'<tour-offers v-model="service.offers" :lang="service.lang" :service_id="service.id">'+
			'</tour-offers>'+
		
		'</template>'+
	'</div>' 
}

var PageNotFound = { 
	template: '<div>'+
		'<h2>Страница не найдена</h2>'+
	'</div>' 
}

function addServiceRoutes(routes, type, titles){
	routes.push({
		path: '/' + type,
		name: type, 
		component: ServiceList, 
		props: {type: type},
		meta:{title: titles.many},
	})
	routes.push({
		path: '/'+type+'/add', 
		name: type + '/add', 
		component: ServiceAdd, 
		props: {type: type},
		meta:{ title: titles.create},
	})
	routes.push({
		path: '/'+type+'/:id',
		name: type + '/edit',  
		component: ServiceEdit, 
		props: function(route){
			return {type: type, id: route.params.id} 
		},
		meta: {
			title: function(){ 	
				return titles.one + ' №' + this.params.id
			}
		}
	})
}
var routes = []
routes.push({
	path: '/', 
	name: 'index',
	component: Index, 
	meta:{ title:'Кабинет'}
})

addServiceRoutes(routes, 'tour', {one:'Тур', many:'Туры', create:'Создать тур'})
addServiceRoutes(routes, 'excursion', {one:'Эскурсия', many:'Эскурсии', create:'Создать эскурсию'})
routes.push({
	path: '*', 
	name: '404',
	component: PageNotFound, 
	meta:{title:'Страница не найдена'}
})
var router = new VueRouter({routes: routes})

function getRouteTitle(route){
	var title = route.meta.title
	if(typeof title === 'function')
		title = title.call(route)
	return title || 'Кабинет'
}

router.afterEach((to, from) => {
	Vue.nextTick(() => {
		document.title = getRouteTitle(to)
	});
})

Vue.component('breadcrumbs', {
	data: function(){
		return {
			items: [], 
			title: null
		}
	},
	methods:{
		item: function(path){
			var route = this.$router.match(path) 
			return {path: route.fullPath, title: getRouteTitle(route)}
		},
		update: function(){
			var route = this.$route
			this.title = getRouteTitle(route);
			var list = []
			switch(route.name){
				case 'index':
					break;
				case '404':
					list.unshift(this.item(''))
					break;
				default:
					var path = route.fullPath
					path = path.split('/');
					while(path.length > 1){
						path.pop()
						list.unshift(this.item(path.join('/')))
					}
			}
			deepFreeze(list)
			this.items = list
		}
	},
	mounted: function(){
		this.update()
	},
	watch: {
		$route: function(){
			this.update()			
		}
	},
	'template': 
		'<ol class="breadcrumb">'+
			'<li v-for="item in items" :key="item.path">'+
				'<router-link :to="item.path">'+
					'{{ item.title}}'+
				'</router-link>'+
			'</li>'+
			'<li class="active">{{ title }}</li>'+
		'</ol>'
});

Vue.component('dict-state', {
	data: function(){
		return this.$model.state
	},
	template:
		'<div class="dict-state" v-if="loading || error" >'+
			'<div class="overlay"></div>'+
			'<div class="content" >'+
				'<spinner v-if="loading"></spinner>'+
				'<div v-if="error" class="alert alert-danger text-center" role="alert">'+
					'<strong>Ошибка!</strong> '+
					'Сервис временно недоступен. '+
					'Попробуйте обновить страницу позже.'+
				'</div>'+
			'</div>'+
		'</div>'
})

var model = new SellerApi()
Vue.prototype.$model = model;
var app = new Vue({
	router, 
	data: {ready:false},
	created: function(){
		log('created')
	},
	beforeMount: function (){
		this.$model.load()
		.then(r =>{ this.ready = true})
	},
}).$mount('#app')





</script>