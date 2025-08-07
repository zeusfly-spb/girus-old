<?php ?>
</div>

<div id="app" v-cloak>

	<div class="top">
		<div class="container clearfix">
			<a href="/" class="logo" title="На главную страницу сайта">
				<img src="/img/logo.svg"> Get in Russia
			</a>

			<ul class="pull-right list-inline">
				<li>
					<router-link :to="{name:'index'}">
						Кабинет поставщика
					</router-link>
				</li>
				<li>
					<router-link :to="{name:'orders'}">
						Заявки
					</router-link>
				</li>
				<li>
					<router-link :to="{name:'report'}">
						Отчеты
					</router-link>
				</li>
				<li>
					<router-link :to="{name:'feedback'}">
						Обратная связь
					</router-link>
				</li>
				<li>
					<router-link :to="{name:'profile'}">
						Профиль
					</router-link>
				</li>

				<li><a href="/ru/seller/logout">Выход</a></li>
			</ul>
		</div>
	</div>
	<div class="container">
		<dict-state></dict-state>
		<breadcrumbs></breadcrumbs>
		<router-view v-if="ready"></router-view>
	</div>
</div>
<div class="container">


<style>

	.top{
		background: #333;
		color: #fff;
		padding: 10px 0;
		margin-bottom: 10px;
		line-height: 30px;
		box-shadow: 0 6px 6px rgba(0,0,0,.175);
	}
	.top a{
		color: #fff;
	}
	.top .logo{
		font-size: 24px;
		text-decoration: none!important;
	}
	.top .logo img{
		height: 28px;
		width: auto;
		margin-right: 10px;
		vertical-align: top;
	}
	.top ul{
		margin-bottom: 0;
	}

	[v-cloak]{display: none;}
	.breadcrumb{
		margin-bottom: 10px;
		padding-left: 0;
		background: none;
		font-size: 28px;
	}
	.breadcrumb a{
		text-decoration: none!important;
	}
	h2{
		font-size: 20px;	
		font-weight: normal;
	}

	.dict-state{
		position: fixed;
		left: 0; right: 0;
		top: 0; bottom: 0;
		z-index: 50000,;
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


	.table>thead>tr>th{
		border-bottom: none;
	}

	.table-service{
		margin: 20px 0;
	}

	.table-service tbody {
		cursor: pointer;
	}
	.table-service  .title{
		font-weight: 700;
	}
	.table-service  .img{
		width: 100px;
		height: 75px;
		background-color: #eee;
		background-size: cover;
    	background-position: center;
    	background-repeat: no-repeat;
	}


	

	.table-summary , .table-summary th{
		text-align: center;
	}
	.table-summary thead th{
		color: #555;
	}
	.table-summary th.text-left{
		text-align: left;	
	}
	.table-summary tbody th {
		text-align: left;
		font-weight: normal;
	}
	.table-summary .total{
		padding-left: 27px;
	}

	.table-report thead th{
		white-space: nowrap;
	}
	.table-report th, 
	.table-report td 
	{
		text-align: center;
	}
	.table-report th:first-child, 
	.table-report td:first-child 
	{
		text-align: left;
	}


	.panel-report .panel-heading{
		font-weight: bold;
	}


	.feedback{
		margin: 20px 0;
	}
	.feedback .item{
	    border-top: 1px solid #eee;
	    padding: 10px 0;

	}
	.feedback .header{
	    color: #777;
	    font-size: 14px;
	}
	.feedback .header .author{
	    font-weight: bold;
	}


	.order .line .name {
		float: left;
		width: 180px;
	}
	.order .line .value {
		margin-left: 200px;
	}
</style>

<link href="/js/v2/input.css" rel=stylesheet> 
<script src="/js/v2/polyfill.js"></script>
<!--
<script src="https://unpkg.com/vue"></script>
-->
<script src="https://cdn.jsdelivr.net/npm/vue@2/dist/vue.js"></script>


<!-- 
<script src="https://unpkg.com/vue-router/dist/vue-router.js"></script>

<script src="https://unpkg.com/vue-router@4.0.15/dist/vue-router.global.js"></script>

-->
<script src="https://unpkg.com/vue-router@3.5.4/dist/vue-router.js"></script>



<script src="https://unpkg.com/http-vue-loader"></script>


<script type="text/javascript" src="/js/ckeditor/ckeditor.js"></script>
<script src="/js/v2/input.js"></script>
<script src="/js/v2/time.js"></script>
<script src="/js/v2/date.js"></script>
<script src="/js/v2/api.js"></script>

<script>
var log = console.log








var ServiceSummary = {
	props:['report'],
	data: function(){
		return { data: null }
	},
	watch:{
		report: function() {
			this.setData(this.report)
		}
	},
	methods:{
		setData: function(list){
			var count = {}, type = {}, status = {}, total = 0
			list.forEach(function(r){
				var v = r.count, t = r.type, s = r.status;
				if(! count[s]) count[s] = {}
				count[s][t] = v
				status[s] = (status[s] || 0) + v
				type[t] = (type[t] || 0) + v
				total += v
			})
			var report = {
				count: count,
				type: type,
				status: status,
				total: total
			}
			deepFreeze(report)
			this.data = report;	
		},
		
		
		count: function(status, type){
			var row = this.data.count[status]
			var count = row ? row[type]  : 0
			return count || '-';
		},
		status_count: function(status){
			return this.data.status[status]
		},
		type_count: function(type){
			return this.data.type[type]
		},
		total_count: function(){
			return this.data.total
		},
		link: function(type, stauts){
			var route = {name: type}
			if(stauts)
				route.query ={status: stauts}
			return route
		},
		link_add: function(type){
			return {name: type+'/add'}
		},

	},
	computed:{
		status: function(){
			return this.$model.dict.status
		},
		type: function(){
			return this.$model.dict.type
		},
		
	},
	template: 
	'<div v-if="report">'+
  		'<h2>'+
  			'Услуги'+
  		'</h2>'+
		'<table class="table table-summary" v-if="data">'+
			'<thead>' + 
				'<tr>'+	
					'<th class="text-left">Статус</th>'+
					'<th v-for="t in type">'+
						'<router-link :to="link(t.id)">'+
							'{{t.title.one}}'+
						'</router-link>'+
					'</th>'+
					'<th>Итого</th>'+
				'</tr>'+
			'</thead>' + 
			'<tbody>' + 
				'<template v-for="s in status">'+
					'<tr v-if="status_count(s.id)">'+
						'<th :class="s.class">'+
							'<i :class="s.icon"></i> '+
							'{{s.name}}'+
						'</th>'+
						'<td v-for="t in type">'+
							'<router-link :to="link(t.id, s.id)">'+
								'{{ count(s.id, t.id) }}'+
							'</router-link>'+
						'</td>'+
						'<td>{{ status_count(s.id) }}</td>'+
					'</tr>'+
				'</template>'+
				'<tr>'+	
					'<th class="total">Итого</th>'+
					'<td v-for="t in type">'+
						'<router-link :to="link(t.id)">'+
							'{{ type_count(t.id) }}'+
						'</router-link>'+
					'</td>'+
					'<td>{{ total_count() }}</td>'+
				'</tr>'+
				'<tr>'+	
					'<td></td>'+
					'<td v-for="t in type">'+
						'<router-link :to="link_add(t.id)">'+
							'Добавить'+
						'</router-link>'+
					'</td>'+
					'<td></td>'+
				'</tr>'+
			'</tbody>' + 
		'</table>'+
	'</div>'
}


var OrderSummaryRow = {
	props:['row'],
	data: function(){
		var r = this.row
		var status;
		if(r.status == 'total')
			status = {
				name: 'Итого', 
				icon: '',
				class: 'total', 
			}
		else
			status = this.$model.dict.order.status.search(r.status)

		var maxtime = r.maxtime.replace(
			/^(\d+)-(\d+)-(\d+) (\d+:\d+):\d+/, 
			'$3.$2.$1 $4'
		)
		return deepFreeze({
			cost: r.cost,
			count: r.count,
			status: status,
			maxtime: maxtime,
			avg: Math.round(r.cost/r.count),
		})
	},
	template: 
	'<tr>'+	
		'<th :class="status.class">'+
			'<i :class="status.icon"></i> '+
			'{{status.name}}'+
		'</th>'+
		'<td>{{count}}</td>'+
		'<td>{{cost}} ₽</td>'+
		'<td>{{avg}} ₽</td>'+
		'<td>{{maxtime}}</td>'+
	'</tr>'
}


var OrderSummary = {
	components:{ row: OrderSummaryRow },
	props:['report'],
	template: 
	'<div  v-if="report">'+
  		'<h2>'+
  			'Заявки'+
  		'</h2>'+

		'<table v-if="report.length" class="table table-summary table-summary-order">'+
			'<thead>' + 
				'<tr>'+	
					'<th class="text-left">Статус</th>'+
					'<th>Количество</th>'+
					'<th>Общая сумма</th>'+
					'<th>Средний чек</th>'+
					'<th>Последняя заявка</th>'+
				'</tr>'+	
			'</thead>' + 
			'<tbody>' + 
				'<row v-for="(r, i) in report" :key="i" :row="r">'+	
				'</row>'+	
			'</tbody>' + 
			'<tfoot>' + 
				'<tr>'+	
					'<td colspan="4"></td>'+
					'<td>'+
						'<a href="/ru/seller/orders" class="btn btn-default">'+
							//'<icon-open></icon-open>'+
							'Показать все заявки'+
						'</a>'+
					'</td>'+
				'</tr>'+	
			'</tfoot>' + 
		'</table>' + 
		'<p v-else>У Вас нет ни одной заявки</p>'+
	'</div>'

}

/** Главная страница **/
var Index = { 
	components:{
		'service-summary': ServiceSummary,
		'order-summary': OrderSummary,
	},
	data:function(){
		return {
			service: null,
			order: null,
		}	
	},
	beforeMount: function(){
		this.$model.getSummary()
		.then(r => {
			this.service = r.service
			this.order = r.order
		})
	},
	template: '<div>'+
		'<service-summary :report="service"></service-summary>'+
		'<order-summary  :report="order"></order-summary>'+
	'</div>' 
}
/********************************************************/

var ProfileForm = { 
	data: function(){
		return {
			name: null,
			phone: null,
			error: null,
			loading: false
		}
	},
	methods: {
		getString: function(val, name){
			val = val === null ? '' :  val.trim()
			if(val.length)
				return val;
			throw new Error(name + ': обязательно к заполнению')	
		},
		getData: function(){
			var name = this.getString(this.name, 'Фамилия, имя, отчество')
			var phone = this.getString(this.phone, 'Телефон')
			if(! /^[0-9\+\-()]+$/.test(phone))
				throw new Error('Телефон: поле зхаполнено неверно')	
			return {name: name, phone: phone}
		},
		save: function(){
			try{
				this.error = null
				this.send(this.getData());
			}catch(e){
				this.error = e.message
				log(e)
			}
		},
		send: function(data){
			this.loading = true;
			this.$model.setUserProfile(data)
			.then(r => {
				this.loading = false
			})
			.catch(e => {
				alert(e)
				this.loading = false
			});
		}
	},
	beforeMount: function(){
		this.$model.getUserProfile()
		.then(r => {
			this.name = r.name
			this.phone = r.phone
		})
	},
	template: '<div>'+
		'<div class="form-group">' + 
			'<label>Фамилия, имя, отчество</label>'+
			'<input type="text" class="form-control"  v-model="name" />'+
		'</div>'+
		'<div class="form-group">' + 
			'<label>Телефон</label>'+
			'<input type="text" class="form-control"  v-model="phone" />'+
		'</div>'+
		'<div class="text-right">'+
			'<div v-if="error" class="text-danger">{{error}}</div>' + 
			'<spinner v-if="loading"></spinner>'+
			'<bs-button v-else @click="save" class="btn-primary">'+
				'Сохранить' + 
			'</bs-button> ' +
		'</div>'+
	'</div>' 
}

var PasswordForm = { 
	data: function(){
		return {
			password1: null,
			password2: null,
			error: null,
			loading: false
		}
	},
	methods: {
		getString: function(val, name){
			val = val === null ? '' :  val.trim()
			if(val.length)
				return val;
			throw new Error(name + ': обязательно к заполнению')	
		},
		getData: function(){
			var password1 = this.getString(this.password1, 'Новый пароль')
			var password2 = this.getString(this.password2, 'Повторите пароль')
			if(password1.length < 6)
				throw new Error('Пароль должен быть не короче 6 символов')	
			if(password1 != password2)
				throw new Error('Введенные пароли не совпадают')	
			return password1
				
		},
		save: function(){
			try{
				this.error = null
				this.send(this.getData())
			}catch(e){
				this.error = e.message
				log(e)
			}
		},
		send: function(password){
			this.loading = true;
			this.$model.setUserPassword(password)
			.then(r => {
				this.password1 = null
				this.password2 = null
				this.loading = false
			})
			.catch(e => {
				alert(e)
				this.loading = false
			});
		}
	},
	template: '<div>'+
		'<div class="form-group">' + 
			'<label>Новый пароль</label>'+
			'<input type="password" class="form-control"  v-model="password1" />'+
		'</div>'+
		'<div class="form-group">' + 
			'<label>Введите пароль ещё раз</label>'+
			'<input type="password" class="form-control"  v-model="password2" />'+
		'</div>'+
		'<div class="text-right">'+
			'<div v-if="error" class="text-danger">{{error}}</div>' + 
			'<spinner v-if="loading"></spinner>'+
			'<bs-button v-else @click="save" class="btn-primary">'+
				'Сохранить' + 
			'</bs-button> ' +
		'</div>'+
	'</div>' 
}


var Profile = { 
	components:{
		'profile-form': ProfileForm,
		'password-form': PasswordForm,
	},
	template: '<div>'+
		'<div>'+
			'<h2>Мои данные</h2>'+
			'<profile-form></profile-form>'+
		'</div>'+
		'<div>'+
			'<h2>Пароль</h2>'+
			'<password-form></password-form>'+
		'</div>'+
	'</div>' 
}



var FeedbackForm = { 
	props: ['order_id'],
	data: function(){

		return {
			text: null,
			error: null,
			loading: false
		}
	},
	methods: {

		getString: function(val, name){
			val = val === null ? '' :  val.trim()
			if(val.length)
				return val;
			throw new Error(name + ': обязательно к заполнению')	
		},
		save: function(){
			try{
				this.error = null
				this.send(this.getString(this.text, 'Текст сообщения'))
			}catch(e){
				this.error = e.message
				log(e)
			}
		},
		send: function(text){
			this.loading = true;
			var promise = this.order_id 
				? this.$model.sendOrderFeedback(this.order_id, text) 
				: this.$model.sendFeedback(text);

			promise.then(r => {
				this.loading = false;
				this.text = null;
				this.$emit('feedback-sent')
			})
			.catch(e => {
				alert(e)
				this.loading = false
			});
		}
	},

	template: '<div>'+
		'<div class="form-group">' + 
			'<label>Отправить сообщение:</label>'+
			'<textarea class="form-control" v-model="text" '+
				'placeholder="Текст сообщения" />'+
			'</textarea>'+
		'</div>'+
		'<div class="text-right">'+
			'<div v-if="error" class="text-danger">{{error}}</div>' + 
			'<spinner v-if="loading"></spinner>'+
			'<bs-button v-else @click="save" class="btn-primary">'+
				'Отправить' + 
			'</bs-button> ' +
		'</div>'+
	'</div>' 
}


var FeedbackList = { 
	props: ['order_id'],
	data: function(){
		return {list: []}
	},
	methods: {
		getAuthor: function(val){
			if(this.order_id)
				return val == 'user' ? 'Покупатель' : 'Я'
			else
				return val == 'admin' ? 'Администратор' : 'Я'
		},
		getTime: function(val){
			return val.replace(
				/^(\d+)-(\d+)-(\d+) (\d+:\d+):\d+/, 
				'$3.$2.$1 в $4'
			)
		},
		load: function(){
			var promise = this.order_id 
				?  this.$model.getOrderFeedbackList(this.order_id)
				: this.$model.getFeedbackList();
			promise.then(r => {this.list = r})
		},
	},
	beforeMount: function(){
		this.load()
	},
	template: 
	'<div class="feedback">'+
		'<div v-for="item, index in list" :key="index"  class="item">'+
			'<div class="header">' + 
				'<span class="author">' + 
					'{{ getAuthor(item.author)}}' + 
				'</span>, '+ 
				'<span class="time">' + 
					'{{ getTime(item.time) }}'+
				'</span>'+ 
			'</div>'+ 
			'<div class="text">' + 
				'{{item.text}}' + 
			'</div>'+ 
		'</div>'+ 
	'</div>' 
}





var FeedbackBase = { 
	props:['order_id'],
	components:{
		'feedback-form': FeedbackForm,
		'feedback-list': FeedbackList,
	},
	methods: {
		feedbackSent: function(){
			this.$refs.list.load()
		}
	},
	template: '<div>'+
		'<feedback-form :order_id="order_id" @feedback-sent="feedbackSent"></feedback-form>' + 
		'<feedback-list :order_id="order_id" ref="list"></feedback-list>' + 
	'</div>' 
}




var FeedbackSellerAdmin = { 
	components:{ 'feedback-base': FeedbackBase},
	template: 
	'<div>' + 
		'<h2>Переписка с администратором</h2>' + 
		'<feedback-base></feedback-base>' + 
	'</div>'
}


var FeedbackOrder = { 
	props:['order_id'],
	components:{ 'feedback-base': FeedbackBase},
	template: '<feedback-base :order_id="order_id"></feedback-base>'
}





var OrderRow = { 
	components:{},
	props: ['order'],
	computed:{
		status: function(){
			return this.$model.dict.order.status.search(this.order.status)
		},
		messages: function(){
			var count  = this.order.msg_count
			if(! count) return ''
			return talk(
				count, 
				'новое сообщение',
				'новых сообщения',
				'новых сообщений'
			)
		},
		goService: function(){
			this.$router.push(this.order.service_type+'/' + this.order.service)
		},
		goOrder: function(){
			this.$router.push('order/' + this.order.id)
		},
	},
	template: 
	'<tr>' + 
		'<td>{{order.id}}</td>' + 
		'<td>'+
			'<div class="service-info">{{order.service_info}}</div>'+ 
			'<div class="order-params">{{order.order_info}}</div>'+ 
			'<a href="#" @click.prevent="goService" class="small">Подробнее об услуге</a>'+
		'</td>'+ 
		'<td>'+
			'<div>Стоимость: {{order.cost}}</div>'+
			'<div>Оплачено: {{order.pay}}</div>'+
		'</td>' + 
		'<td>'+
			'<div :class="status.class">'+
				'<i :class="status.icon"></i> '+
				'{{status.name}}'+
			'</div>'+
			'<div class="small">'+
				'{{status.info}}'+
			'</div>'+
		'</td>' + 
		'<td>{{messages}}</td>' + 
		'<td>'+
			'<a href="#" @click.prevent="goOrder"  class="btn btn-default">'+
				'Открыть' +
			'</a>' + 
		'</td>' + 
	'</tr>' 
}

var Orders= { 
	components:{
		'order-row': OrderRow
	},
	data:function(){
		return {
			list: null
		}
	},
	beforeMount: function(){
		this.$model.getOrderList()
		.then(r => {
			this.list = r
		})
	},
	methods: {

	},
	template: '<div>'+
		'<div v-if="list && list.length">'+
			'<p>Всего заявок: {{list.length}}</p>'+
			'<table class="table table-condenced">'+
				'<thead>' + 
					'<tr>' + 
						'<th>Номер</th>' + 
						'<th>Описание</th>' + 
						'<th>Стоимость, ₽</th>' + 
						'<th>Статус</th>' + 
					'</tr>' + 
				'</thead>' + 
				'<tbody>' + 
					'<order-row v-for="item, index in list" :key="item.id" :order="item">' + 
					'</order-row>' + 
				'</tbody>' + 
			'</table>' + 
		'</div>' +
		'<p v-else-if="list">У Вас пока нет заявок</p>'+
		'<div v-else class="text-center">'+
			'<spinner></spinner>'+
		'</div>'+
	'</div>' 
}






var OrderStatus = { 
	props:['order'],
	data: function(){
		return {open:false}
	},
	methods:{
		show:function(){
			this.open = true;
		},
	},
	computed:{
		status: function(){
			return this.$model.dict.order.status.search(this.order.status)
		},
		statusHistory: function() {
			var history = [];
			history.push({
				time: this.order._ctime,
				status: {
					'class': 'text-info',
					'icon': 'far fa-clock',
					'name': 'Подтверждена',
				}
			})
			if(this.order._ptime)
				history.push({
					time: this.order._ptime,
					status: {
						'class': 'text-success',
						'icon': 'far fa-check-circle',
						'name': 'Оплачена',
					}
				})
			var isExpired = (this.order.cancel_reason == 'expired')
			if(this.order._xtime){
				history.push({
					time: this.order._xtime,
					status: {
						'class': 'text-danger',
						'icon': isExpired ? 'fas fa-ban' : 'far fa-times-circle',
						'name': 'Аннулирована',
					}
				})
				if(this.order._etime && this.order._xtime != this.order._etime)
					history.push({
						time: this.order._etime,
						status: {
							'class': 'text-muted',
							'icon': 'fab fa-creative-commons-nd',
							'name': 'Средства возвращены',
						}
					})
			}
			return history
		},
	},

	template:
	'<div>' +
		'<div :class="status.class">'+
			'<i :class="status.icon"></i> '+
			'{{status.name}}'+
		'</div>'+
		'<div class="small">'+
			'{{status.info}}'+
		'</div>'+
		'<table v-if="open" class="table" style="width:auto">'+
			'<tbody>'+
			'<tr v-for="h, i in statusHistory" :key="i" :class="h.status.class">'+
				'<td><i :class="h.status.icon"></i></td>'+
				'<td>{{ h.time }}</td>'+
				'<td>{{ h.status.name }}</td>'+
			'</tr>'+
			'</tbody>'+
		'</table>'+
		'<a v-else class="small" href="#" @click.prevent="show">'+
			'Показать историю'+
		'</a>'+
	'</div>'
}



var payment_status = deepFreeze(new Dict(
	{id:'started', name:'В обработке', icon: 'far fa-clock', 'class': 'text-info'},
	{id:'completed', name:'Успешно', icon: 'far fa-check-circle','class': 'text-success'},
	{id:'canceled', name:'Отменено',  icon: 'far fa-times-circle','class': 'text-muted'},
))




var OrderPayments = {
	props:['payments'],
	data: function(){
		return {open: false}
	},
	methods:{
		show:function(){
			this.open = true;
		},
	},
	computed:{
		paymentHistory: function(){
			var list = []
			this.payments.forEach(function(p){
				list.push({
					value: p.value, 
					time: p._ctime, 
					status: payment_status.search(p.status)
				})
			})
			return list
		},
	},
	template:
	'<div>' +
		'<table v-if="open" class="table" style="width:auto">'+
			'<tbody>'+
			'<tr v-for="p, i in paymentHistory" :key="i" :class="p.status.class">'+
				'<td><i :class="p.status.icon"></i></td>'+
				'<td>{{ p.time }}</td>'+
				'<td class="text-right">{{ p.value }} ₽</td>'+
				'<td>{{ p.status.name }}</td>'+
			'</tr>'+
			'</tbody>'+
		'</table>'+
		'<a v-else class="small" href="#" @click.prevent="show">'+
			'Показать платежи'+
		'</a>'+
	'</div>'

}

var OrderLine = { 
	props:['name'],
	template:
	'<div class="line clearfix">' +
		'<div class="name">{{name}}</div>' +
		'<div class="value"> <slot></slot></div>' +
	'</div>'
}

var Order = { 
	props:['id'],
	components:{
		keyval: OrderLine,
		order_status: OrderStatus, 
		order_payments: OrderPayments, 
		feedback: FeedbackOrder 
	},
	data:function(){
		return {
			order: null
		}
	},
	beforeMount: function(){
		this.$model.getOrder(this.id)
		.then(r => {
			this.order = r
		})
	},
	methods: {
		goService: function(){
			this.$router.push(this.order.service_type+'/' + this.order.service)
		},
		getStatus: function(status){
			return this.$model.dict.order.status.search(status)
		},
		
	},
	computed:{
		service_info: function(){
			return this.order._service_type+': '+ 
				this.order._service_info.replace(/&nbsp;/gi, ' ')
		},
		isCancelled: function(){
			return this.order.status == 'canceled' 
		},
		isBack: function(){
			return this.order.back > 0
		},
		backTitle: function(){
			return this.isCancelled() ? 'Возвращено' : 'К возврату'
		},

		
	},
	template: '<div>'+
		'<div v-if="order" class="order">'+
			'<keyval name="Номер заявки">{{order.id}}</keyval>'+
			'<keyval name="Услуга">'+
				'{{service_info}}<br>'+
				'<a href="#" @click.prevent="goService" class="small">'+
					'Подробнее об услуге'+
				'</a>'+
			'</keyval>'+
			'<keyval name="Дата">{{order._date}}</keyval>'+
			'<keyval v-for="kv, i in order.details" '+
				':key="i" :name="kv[0]">{{kv[1]}}</keyval>'+

			'<keyval name="Статус заявки">'+
				'<order_status :order="order" />'+
			'</keyval>'+
			'<keyval name="Стоимость">{{order.cost}} ₽</keyval>'+
			'<keyval name="Оплачено">{{order.pay}} ₽'+
				'<order_payments v-if="order.payments.length" :payments="order.payments" />'+
			'</keyval>'+
			// штрф и возврат
			'<keyval v-if="order.fine || order.visa_fine" name="Штраф">'+
				'<div v-if="order.fine">{{order.fine }} ₽ за аннулирование заявки</div>' + 
				'<div v-if="order.visa_fine">{{order.visa_fine }} ₽ за визовую поддержку</div>' + 
			'</keyval>'+
			'<keyval  v-if="isBack"  name="backTitle">{{order.back}} ₽</keyval>'+
			// Данные покупателя
			'<template v-if="order._user">'+
				'<keyval name="Покупатель">{{order._user.name}}</keyval>'+
				'<keyval name="Телефон">{{order._user.phone}}</keyval>'+
				'<keyval name="Эл. почта">{{order._user.email}}</keyval>'+
			'</template>'+
			// Только  покупатель:
			// 	Виза if(! $isSeller)
			//  отзывы if($this->feedback)

			// переписка !!!
			'<h2>Переписка с покупателем</h2>' + 
			'<feedback :order_id="order.id"></feedback>' + 
		'</div>' +



		'<pre>{{order}}</pre>'+
	'</div>' 
}




var report_items = deepFreeze(new Dict(
	{id:'booked', name:'Новые заявки'},
	{id:'completed', name:'Оплаченные заявки'},
	{id:'canceled', name:'Аннулированные заявки'},
))
var group_items =  deepFreeze(new Dict(
	{id:'date', name:'Дата'},
	{id:'service_type', name:'Тип услуги'},
	{id:'service', name:'Услуга'},
))



var ReportForm = { 
	data: function(){
		var type_items = []
		this.$model.dict.type.forEach(function(e){
			type_items.push({id: e.id, name: e.title.one})
		})
		deepFreeze(type_items)

		var today = new Day()
		var date ={min:today, max:today.addDays(-7)}

		var date ={min:today, max:today.addYears(-3)}
		return {
			report_items: report_items, 
			report: report_items[2].id,
			group_items: group_items, 
			group: group_items[0].id,
			type_items: type_items, 
			service_type: null, 
			date: date, 
			loading: false
		}
	},
	methods: {
		submit: function(){
			var min = this.date.min.iso;
			var max = this.date.max.iso;
			if(min > max){
				var swap = min;
				min = max;
				max = swap;
			}
			var data = {
				report: this.report,
				group: this.group,
				service_type: this.service_type, 
				date: {min: min, max: max}
			}
			this.$emit('submit', data)

		},
	},
	
	template: '<div class="form-horizontal">'+
		'<div class="form-group">' + 
			'<label class="col-sm-2 control-label">Тип отчета</label>'+
			'<div class="col-sm-10">'+
				'<input-select :items="report_items" v-model="report" />'+
			'</div>'+
		'</div>'+
		'<div class="form-group">' + 
			'<label class="col-sm-2 control-label">Группировка</label>'+
			'<div class="col-sm-10">'+
				'<input-select :items="group_items" v-model="group" />'+
			'</div>'+
		'</div>'+
		'<div class="form-group">' + 
			'<label class="col-sm-2 control-label">Тип услуги</label>'+
			'<div class="col-sm-10">'+
				'<input-select :items="type_items" v-model="service_type" nullable="true"/>'+
			'</div>'+
		'</div>'+
		'<div class="form-group">' + 
			'<label class="col-sm-2 control-label">Период</label>'+
			'<div class="col-sm-10">'+
				'<input-date-range v-model="date"/>'+
			'</div>'+
		'</div>'+
		'<div class="text-right">'+
			'<bs-button @click="submit" class="btn-primary">'+
				'Показать' + 
			'</bs-button> ' +
		'</div>'+
	'</div>' 
}



var ReportView = { 
	props: ['report'], 
	methods: {
		download: function(){
			window.open(this.report.info.download, '_blank')
		},
		print: function(){
			window.print()
		},
	},
	
	template: '<div class="report">'+
		'<div class="clearfix text-right" style="margin-top: 20px">'+
			'<h2 class="pull-left" style="margin: 0">{{report.info.report}}</h2>'+
			'<div class="pull-right">'+
				'<bs-button @click="download">'+
					'<icon-xls></icon-xls> Скачать'+
				'</bs-button> '+
				'<bs-button @click="print">'+
					'<icon-print></icon-print> Печать'+
				'</bs-button>'+
			'</div>'+
		'</div>'+
		'<div class="info">'+
			'<div>Группировка: {{report.info.group}}</div>'+
			'<div>Тип услуги: {{report.info.service_type || "все типы" }}</div>'+
			'<div>Отчетный период: {{report.info.date}}</div>'+
			'<div>{{report.info.timing}}</div>'+
			'<div>Отчет сформирован по данным на {{report.info.created}}</div>'+
		'</div>'+

		'<table class="table table-report table-hover">'+
		'<thead>'+
			'<tr>'+
				'<th>{{report.info.group}}</th>'+
				'<th>Количество заявок</th>'+
				'<th>Общая cумма</th>'+
				'<th>Средний чек</th>'+
			'</tr>'+
		'</thead>'+
		'<tbody>'+
			'<tr v-for="row, index in report.data" :key="index">'+
				'<td>{{row.group}}</td>'+
				'<td>{{row.count}}</td>'+
				'<td>{{row.cost}}</td>'+
				'<td>{{row.avg}}</td>'+
			'</tr>'+
		'</tbody>'+
		'<tfoot>'+
			'<tr>'+
				'<th>Итого</th>'+
				'<th>{{report.total.count}}</th>'+
				'<th>{{report.total.cost}}</th>'+
				'<th>{{report.total.avg}}</th>'+
			'</tr>'+
		'</tfoot>'+
		'</table>'+
	'</div>' 
}



var Report = { 
	components:{
		'report-form': ReportForm,
		'report-view': ReportView,
	},
	data: function(){
		return {
			report: null, 
			loading: false
		}
	},
	methods: {
		loadReport: function(params){
			this.loading = true;
			this.$model.getOrderReport(params).then(report => {
				this.loading = false;
				this.showReport(params, report)
			})
		}, 
		showReport:function(params, report){
			var info = report.info
			var data = report.data
			var total = {count: 0, cost: 0, avg: 0}
			data.forEach(function(r){
				r.avg = Math.round(r.cost / r.count)
				total.count += r.count
				total.cost += r.cost
			})
			if(total.count)
				total.avg = Math.round(total.cost / total.count)

			function fmtDate(val) {
				return val.replace(/^(\d+)-(\d+)-(\d+)/, '$3.$2.$1')
			}

			function fmtDateTime(val) {
				return val.replace(
					/^(\d+)-(\d+)-(\d+) (\d+:\d+):\d+/, 
					'$3.$2.$1 $4'
				)
			}
			
			info.created = fmtDateTime(info.created)
			info.report = report_items.search(params.report).name
			info.group = group_items.search(params.group).name
			if(params.service_type)
				info.service_type = this.$model.dict.type
					.search(params.service_type).title.one

			var min = fmtDate(params.date.min) + ' 00:00'
			var max = fmtDate(params.date.max) + ' 23:59'
			info.date = min + ' - ' + max;
			this.report = deepFreeze({
				data: data,
				total: total,
				info: info
			})
		}


	},
	template: '<div>'+
		'<report-form @submit="loadReport"></report-form>' + 
		'<div v-if="loading" class="text-center">'+
			'<spinner></spinner>'+
		'</div>'+
		'<report-view v-else-if="report" :report="report"></report-view>' + 
	'</div>' 
}



/** Список услуг **/
var ServiceRow = {
	props:['service'], 
	data: function(){
		var cursor = 'pointer';
		if(this.service.status == 'create')
			cursor = 'text'
		return {
			cursor:cursor
		}
	},
	methods:{
		param: function(name){
			var id =  this.service[name]
			return this.$model.dict[name].search(id).name
		},
	},
	computed:{
		status: function(){
			var status = this.service.status
			return this.$model.dict.status.search(status)
		},
		town: function(){
			return this.param('town')
		},
		target: function(){
			return this.param('target')
		},
		duration: function(){
			return util.talk(this.service.duration, 'ночь','ночи','ночей')
		},
		img: function(){
			var img = this.service.img
			if(img == null) return null 
			img = img.replace(/^(..)(..)/, '/media/$1/$2/')
			return {backgroundImage: 'url('+img+')'}
		},
		
		
	},
	template: 
	'<tr @click="$emit(\'click\')" style="{cursor:cursor}">'+
		'<td width="1%">'+
			'<div class="img" :style="img"></div>'+
		'</td>'+
		
		'<td>'+
			'<div class="title">{{target}}, {{duration}}</div>'+
			'<div>Откуда: {{town}}</div>'+
			'<div v-if="service.name">&laquo;{{service.name}}&raquo;</div>'+
			'<div>'+
				'Продажа за {{service.pay_days}} сут, '+
				'авторелиз за {{service.stop_days}} сут'+
			'</div>'+
		'</td>'+
		'<td  width="1%"nowrap>'+
			'<div>Код: {{service.id}}</div>'+
			'<div :class="status.class">'+
				'<i :class="status.icon"></i> '+
			'{{status.name}}'+
			'</div>'+
			'<a href="#" @click.prevent="$emit(\'click\')">' + 
				'Открыть'  +
			'</a>' + 

		'</td>'+
	'</tr>'
}

var ServiceList = { 
	props:['type'],
	components:{
		'service-row': ServiceRow
	},
	data: function(){
		var q = this.$route.query
		return {
			list: null,
			showSearch: true,
			query: {
				status: q.status, 
				target: q.target, 
				offset: 0
			},
		}
	},
	watch:{
		list: function(){
			log('watch', this.list.items.length)
		}
	},
	methods: {
		addService: function(){
			this.$router.push(this.type+'/add')
		},
		editService: function(service){
			if(service.status != 'create'){
				alert('Просмотр опублдикованных услуг еще не сделан')
				return;
			}
			this.$router.push(this.type+'/' + service.id)
		},
		toggleSearch: function(){
			this.showSearch = ! this.showSearch
		},
		search: function(){
			this.query.offset = 0 
			this.load().then(res => {this.list = res})
		},
		next: function(){
			// todo блокировать кнопку Далее при загрузке
			// todo обработка ошибок
			this.query.offset = this.list.items.length
			this.load().then(res => {
				res.items = this.list.items.concat(res.items)
				this.list = res
			})
		},
		load: function(){
			return this.$model.getServiceList(this.type, this.query)
			.then(r => {
				r.items.forEach(e => deepFreeze(e))
				return r
			})
		},
	},
	beforeMount: function(){
		this.search()
	},
	template: '<div>'+
		'<div>'+
			'<bs-button @click="addService">'+
				'<icon-plus />  Добавить'+
			'</bs-button> ' +
			'<bs-button @click="toggleSearch" :class={active:showSearch}>'+
				'<icon-search />  Поиск'+
			'</bs-button>' +
		'</div>'+
		'<div v-if="showSearch">'+
			// todo сверстать нормално!
			'<div class="row">'+
				'<div class="col-sm-5">'+
					'<div class="form-group">'+
						'<label>Статус</label>'+
						'<input-select :items="$model.dict.status" '+
							' v-model="query.status" nullable="true"  />'+
					'</div>'+
				'</div>'+
				'<div class="col-sm-5">'+
					'<div class="form-group">'+
						'<label>Направление</label>'+
						'<input-select :items="$model.dict.target" '+
							' v-model="query.target" nullable="true"  />'+
					'</div>'+	
				'</div>'+
				'<div class="col-sm-2">'+
					'<div class="form-group">'+
						'<label>&nbsp</label>'+
						'<div>'+
							'<bs-button class="btn-primary" @click="search">'+
								'Поиск'+
							'</bs-button>'+
						'</div>'+
					'</div>'+
				'</div>'+
			'</div>'+	
		'</div>'+
		'<template v-if="list">'+
			'<table class="table table-hover small table-service">'+
			/*
			'<thead>'+
				'<tr>'+
					'<th>Код</th>'+
					'<th>Статус</th>'+
					'<th></th>'+
					'<th>Описание</th>'+
				'</tr>'+
			'</thead>'+
			'*/
			'<tbody title="Открыть">'+
				'<service-row v-for="(s, i) in list.items" :key="s.id" '+
					' :service="s" @click="editService(s)" >'+
				'</service-row>'+
			'</tbody>'+
			'</table>'+
			'<div class="text-center" v-if="list.next">'+
				'<bs-button class="" @click="next">'+
					'<icon-down /> Показать еще'+
				'</bs-button>'+
			'</div>'+
		'</template>'+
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
	'<div class="panel panel-default">'+
		'<div class="panel-heading">Основная информация</div>'+
		'<div class="panel-body">'+
			'<div class="form-group">'+
				'<label>'+
					'Языковые версии сайта, на которых будут размещена услуга:'+
				'</label>'+
				'<div>'+
					'<label class="checkbox-inline" '+
						'v-for="l in dictLangs()" :key="l.id">'+
						'<input type="checkbox" :value="l.id" v-model="lang"> '+
						'{{ l.name }}'+
					'</label> '+
				'</div>'+
				'<div class="help-block" v-if="hasEng">'+
					'* При выборе английского языка услуга автоматически '+
					'публикуется на всех иностранных языках'+
				'</div>'+
			'</div>	'+
			'<params :value="{}" :type="type" ref="params"></params>'+
		'</div>'+
		'<div class="panel-footer text-right">'+
			'<div v-if="error" class="text-danger">{{error}}</div>'+
			'<spinner v-if="loading"></spinner>'+
			'<button v-else class="btn btn-primary" v-on:click="save">'+
				'Добавить'+
			'</button>'+
		'</div>'+
	'</div>' 
}

/** Редактирование услуги **/
var ServiceEdit = { 
	components: {
		'params': httpVueLoader('/js/v2/tour-info-params.vue'),
		'tour-description-form': httpVueLoader('/js/v2/tour-description-form.vue'),
		'tour-images-form': httpVueLoader('/js/v2/tour-img-form.vue'),
		'input-offers-excursion': httpVueLoader('/js/v2/input-offers-excursion.vue'),
		'input-offers-tour': httpVueLoader('/js/v2/input-offers-tour.vue'),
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
			this.service = res
		}).catch(e => {
			log("can;t open ", e)
		})
	},

	computed: {
		is_tour:  function(){
			return this.service.type == 'tour'
		},
		langInfo: function(){
			var list = [], en = false, foreign = false	
			var dictLang = this.$model.dict.lang
			var thisLang = this.service.lang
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
	methods:{
		save: function(){
			try{
				this.error = null
				var info = this.$refs.params.getData();
				this.loading = true;
				this.$model.saveServiceInfo(this.service.type, this.id, info)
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
		
		'<div class="panel panel-default">'+
		'<div class="panel-heading">Основная информация</div>'+
		'<div class="panel-body">'+

			'<div class="form-group">'+
				'<label style="display:inline-block">'+
					'Языковые версии сайта:'+
				'</label>'+
				'<span class="text-info" style="padding-left:20px">'+
					'{{ langInfo }}'+
				'</span>'+
			'</div>'+
			'<params :value="service.info" :type="service.type" ref="params">'+
			'</params>'+

		'</div>'+
		'<div class="panel-footer text-right">'+
			'<div v-if="error" class="text-danger">{{error}}</div>'+
			'<spinner v-if="loading"></spinner>'+
			'<button v-else class="btn btn-primary" v-on:click="save">'+
				'Сохранить'+
			'</button>'+
		'</div>'+
		'</div>'+




		'<tour-description-form '+
			':value="service.description" '+
			':service="service" >'+
		'</tour-description-form>'+

		'<tour-images-form v-model="service.images"  :service="service">'+
		'</tour-images-form>'+

		
		'<input-offers-tour v-if="is_tour" :service="service">'+
		'</input-offers-tour>'+
		'<input-offers-excursion v-else :service="service">'+
		'</input-offers-excursion>'+
		
	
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
routes.push({
	path: '/profile', 
	name: 'profile',
	component: Profile, 
	meta:{ title:'Профиль'}
})
routes.push({
	path: '/report', 
	name: 'report',
	component: Report, 
	meta:{ title:'Oтчеты'}
})
routes.push({
	path: '/feedback', 
	name: 'feedback',
	component: FeedbackSellerAdmin, 
	meta:{ title:'Обратная связь'}
})

routes.push({
	path: '/order', 
	name: 'orders',
	component: Orders, 
	meta:{ title:'Заявки'}
})

routes.push({
	path: '/order/:id', 
	name: 'order',
	component: Order, 
	props: function(route){
		return {id: route.params.id} 
	},
	meta: {
		title: function(){ 	
			return 'Заявка №' + this.params.id
		}
	}
})





addServiceRoutes(
	routes, 'tour', 
	{one:'Тур', many:'Туры', create:'Создать тур'}
)
addServiceRoutes(
	routes, 'excursion', 
	{one:'Эскурсия', many:'Эскурсии', create:'Создать эскурсию'}
)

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


Vue.use((Vue) => {
	Vue.prototype.$bubble = function $bubble(eventName, ...args) {
		var comp = this;
		do{
			comp.$emit(eventName, ...args)
			comp = comp.$parent
		}while(comp);
	}
});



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