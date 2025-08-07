<?php


?>




<div id="app" v-cloak>
	<br><br><br>
	<calendar>	
	</calendar>	

	


</div>
<style>
[v-cloak]{display: none;}
.calendar .table{
	font-size: 14px;
	user-select: none;
	border-bottom: 1px solid #ddd;
}
.calendar .table th{
	text-align: left; 
	font-weight: normal;
	padding: 2px 4px;
}

.calendar .table td{
	text-align: center; 
	padding: 2px 4px;
	color: #aaa;
}


.calendar .header{color: #aaa;}
.calendar .header .we{color:#d44950}

.calendar .data th{ 
	text-align: left;
	Qcolor: #aaa;
}
.calendar tr.data:hover{ 
	background: #f5f5f5; 
}
.calendar tr.data:hover > th{
	color: #000;
}
.calendar .table td.enable{
	cursor: pointer;
	color: #333;
}
.calendar .table td.we{
	color:#a94442;
}
.calendar td.enable:hover{
	background: #ddd;
}
.calendar td.active{
	background: #337ab7!important;
	color: #fff!important;
}

.calendar td.today {
	position: relative;
}
.calendar td.today:before {
	content: '';
	display: inline-block;
	border: solid transparent;
	border-width: 0 0 6px 6px;
	border-bottom-color: #337ab7;
	border-top-color: rgba(0, 0, 0, 0.2);
	position: absolute;
	bottom: 4px;
	right: 4px;
}

</style>




<script src="https://unpkg.com/vue"></script>
<script src="https://unpkg.com/http-vue-loader"></script>

<script src="/js/v2/api.js"></script>
<script src="/js/v2/input.js"></script>
<script src="/js/v2/date.js"></script>
<link href="/js/v2/input.css" rel=stylesheet> 


<script>
var log = console.log


var calendar = new Calendar();





function createTable(day){
	var day = day.getMonthStart()
	var m = day.m;

	var table = [], maxsize = 0;
	while(table.length < 12){
		var row  = {month: calendar.getMonth(day.m), year: day.y, days: []};
		//row.push(day.y + " " + calendar.getMonth(day.m));
		table.push(row)
		for(var i = 0; i < day.w; i++)
			row.days.push('-');
		var m = day.m,  w
		while(day.m == m){
			w = day.w 
			row.days.push(day);
			day = day.getNextDay()
		}
		if(maxsize < row.days.length)
			maxsize = row.days.length;
	}
	for(var i = 0; i < table.length; i++)
		while(table[i].days.length < maxsize)
			table[i].days.push('-')

	var header = []
	for(var i = 0; i < maxsize; i++)
		header.push(calendar.getWeekDay(i % 7))
	return {
		header: header, 
		rows: table
	}
}



function binsearch(ar, el) {
    var m = 0;
    var n = ar.length - 1;
    while (m <= n) {
        var k = (n + m) >> 1;
        if (el > ar[k]) 
            m = k + 1;
        else if(el < ar[k])
            n = k - 1;
        else
            return k;
    }
    return -m - 1;
}
/*
есть ранее выбранные даты, выбранный диапазон 
есть доступный для редактьирования диапазон (сегодня + год)
в свернутом виде показываем выбранный ддиапазон
в развернутом виде sum(выбранный, доступный)

если ничего не выбрано - 3 ближайших месяца


*/
 

 
Vue.component('calendar', {
	data: function(){
		
		var today = new Day()
		var table = createTable(today) 
		return {
			table: table,
			today: today, 
			value: [],
		}
	},
	computed: {
		
	},
	methods: {
		getClass: function(d) {
			if(! d.iso) return {}
			return {
				we: d.w > 4,
				active: binsearch(this.value, d.iso) >= 0,
				today: this.today.equals(d),
				enable: this.today.compare(d) <= 0
			}
		},
		getHint: function(d){
			if(!d.iso) return;
			return d.iso.replace(/(\d+)-(\d+)-(\d+)/, '$3.$2.$1')	
		},
		click: function (e) {
			var d = e.target.dataset.d
			if(! d) return;
			var i = binsearch(this.value, d);
			if(i < 0)
				this.value.splice(-i-1, 0, d);
			else
				this.value.splice(i, 1);
		},
		reset: function(){
			this.value.splice(0, this.value.length);
		},
		expand: function(){
		},
		showDialog: function(){
			this.$refs.dialog.show()
		},
		addDates: function(val){
			if(val.min.compare(val.max) > 0) throw "ERROR"
			/*
			for(var d = val.min; d.compare(val.max) <= 0; d = d.getNextDay()){
				if(val.wdays.indexOf(d.w) < 0)
					continue
				var key = d.iso.substring(0, 7)
				if(!(key in this.index))
					continue
				var list = this.values[this.index[key]]
				if(list.indexOf(d.iso) < 0)
					list.push(d.iso)
			}
			*/
		},
		delDates: function(val){

		},
	},
	'template':
		'<div class="calendar">'+
		'<table class="table table-condensed" @click="click">'+
			'<tbody>'+
			'<tr class="header">'+
				'<th></th>'+
				'<th></th>'+
				'<th v-for="(h, i) in table.header" :class="{we: (i % 7 > 4)}">'+
					'{{ h }}'+
				'</th>'+
			'</tr>'+
			'<tr class="data" v-for="row in table.rows">'+
				'<th class="year">{{row.year}}</th>'+
				'<th class="month">{{row.month}}</th>'+
				'<td v-for="(d, i) in row.days" :key="d.iso" :data-d="d.iso"'+
					':class="getClass(d)" :title="getHint(d)">'+
					'{{ d.d || "•" }}'+
				'</td>'+
			'</tr>'+
			'</tbody>'+
		'</table>'+

			'<div class="text-right">'+
				'<button class="btn btn-default" v-on:click="showDialog">'+
					'Добавить или удалить даты'+
				'</button> '+
				'<button class="btn btn-default" v-on:click="reset" >'+
					'Сбросить все даты'+
				'</button> '+
				'<button class="btn btn-default" v-on:click="expand" Qv-if="expandable" >'+
					'Показать следующие месяцы'+
				'</button> '+
			'</div>'+
			'<dialog-dates ref="dialog" v-on:dates-add="addDates" v-on:dates-del="delDates" />'+
		'</div>'
})







var app = new Vue({
	el: '#app',
	data: {

		
		
	},
	computed: {

		
	},
	
	beforeMount: function (){
		
	},
	methods: {
		
		
	},
	
})



</script>