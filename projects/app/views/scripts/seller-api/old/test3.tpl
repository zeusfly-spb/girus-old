<?php


?>

<div id="app" v-cloak>
	<dict-state></dict-state>


	<breadcrumbs></breadcrumbs>
	<router-view></router-view>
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



</style>
<link href="/js/v2/input.css" rel=stylesheet> 

<script src="/js/v2/polyfill.js"></script>
<script src="https://unpkg.com/vue"></script>
<script src="https://unpkg.com/http-vue-loader"></script>
<script src="https://unpkg.com/vue-router/dist/vue-router.js"></script>
<script src="/js/v2/input.js"></script>
<script>
var log = console.log

/*

function items(){
	if(arguments.length)
		Array.prototype.push.apply(this, arguments);
	log('construct', this)
}
items.prototype = Object.create(Array.prototype);

items.prototype.array = function(){
	return Array.prototype.slice.call(this);
}
items.prototype.json = function(){
	return JSON.stringify(this.array());
}

items.prototype.map = function(){
	if(! this._map){
		var map = {};
		this.forEach(function(v){map[v.id] = v})
		this._map = map
	}
	return this._map

}
items.prototype.search = function(){
	var l = arguments.length;
	log(arguments)
	if(l == 0) 
		return undefined;
	if(l == 1)
		return this.map()[arguments[0]]
	var res = [];
	for(var i = 0; i < l; i++){
		var v = this.map()[arguments[i]]
		if(v) res.push(v)
	}
	return res;
}


console.log("--------------------")
var x = new items({id:1},{id:2},{id:4},{id:5},{id:6})
console.log(x.json())
for(var i = 0; i < 7; i++){
	log('search', i, '=', x.search(i))
}
console.log(items.seqrch(1,2,3,4,5))
console.log("--------------------")
*/
function SellerApi(){

	this.state = {
		loading: false,
		error: null
	}

	function find(list, id){
		return list.find(function(item){
			return item.id == id
		})
	}
	this.dict = {}

	this.dict.serviceTypes = [
		{
			id: 'tour',
			title: {one:'Тур', many:'Туры', create:'Создать тур'}
		},
		{
			id: 'excursion',
			title: {one:'Эскурсия', many:'Эскурсии', create:'Создать эскурсию'}
		}
	]

	this.getServiceTypeList = function(){
		return this.dict.serviceTypes;	
	}
	this.getServiceType = function(id){
		return find(this.dict.serviceTypes, id);	
	}
	this.getServiceTitle = function(type, id){
		var title = this.getServiceType(type).title
		return id ? (title.one + ' №' + id) : title.many
	}
	deepFreeze(this.dict)

	this.test = function(){
		this.state.loading = true
		delay(2000).then( r => {
			this.state.loading = false
			this.state.error = 'qqq wfff'
		})
	}


}
var model = new SellerApi()

Vue.prototype.$model = model;

var Index = { 
	template: '<div>'+
		'Главная:'+
		'<ul>'+
			'<li v-for="item in $model.getServiceTypeList()">'+
				'<router-link :to="{name: item.id}">'+
					'{{ item.title.many }}'+
				'</router-link>'+
			'</li>'+
		'</ul>'+
	'</div>' 
}

var ServiceList = { 
	props:['type'],
	methods: {
		linkTitle: function(id){
			return this.$model.getServiceTitle(this.type, id)
		},
		link: function(id){
			return {name: this.type + '/edit', params:{id: id}}
		},
		add: function(){
			this.$router.push(this.type+'/add')
		},
		test:function(){
			this.$model.test()
		}
	},
	template: '<div>'+
		'{{ $model.getServiceTitle(type) }}:<br>'+
		'<bs-button @click="add"><icon-plus />  Добавить</bs-button>' +
		'<ul>'+
			'<li v-for="id in 5" :key="id">'+
				'<router-link :to="link(id)">'+
					'{{ linkTitle(id) }}'+
				'</router-link>'+
			'</li>'+
			'<bs-button v-on:click="test" >test</bs-button>'+
		'</ul>'+
	'</div>' 
}
var ServiceAdd = { 
	props: ['type'],
	computed: {
		title: function(){
			return this.$model.getService(this.type).titles.create
		}
	},
	methods:{
	},
	template: '<div>'+
		'Форма добавления тура'+
	'</div>' 
}

var ServiceEdit = { 
	props: ['type', 'id'],
	computed: {
		title: function(){
			return this.$model.getServiceTitle(this.type, this.id)
		}
	},
	watch: {
		$route(to, from) {
			log("TOUR id changed!!!!")
		}
	},
	template: '<div>'+
		'<h2>{{ title }}</h2>'+
		'Редактирование тура: {{$route.params.id}}'+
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
			for(i in list) Object.freeze(list[i])
			Object.freeze(list)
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

var app = new Vue({
	router, 
	data: {
	},
	created: function(){
	}
}).$mount('#app')





</script>