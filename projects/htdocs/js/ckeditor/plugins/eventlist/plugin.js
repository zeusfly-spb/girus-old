"use strict";


(function()
{
	console.log('load plugin')
	var plugin_name = 'eventlist';
	var lang_list = [ 'ru', 'en' ];

	if( CKEDITOR.plugins.get( plugin_name ) )
	{
		return false;
	}

	var dialog_name = plugin_name;
	var command = plugin_name;
	var button = command.charAt( 0 ).toUpperCase() + command.substr( 1 );
	var result_class = 'site_' + plugin_name + '_anchor';
	var img_class = 'cke_' + plugin_name;
	var obj_kind = plugin_name;
	var tag_name = 'em';
	var priority = 1;

	var fontSize = 12;

	CKEDITOR.editor.prototype.createTextImage= function (text){	
		var lines = text.trim().split('\n');
		var e = document.createElement('canvas')
		document.body.appendChild(e);
		var tCtx = e.getContext('2d')
		tCtx.font = fontSize + "px Arial";
		var width = 0;
		for(var i = 0; i < lines.length; i++){
			var w = tCtx.measureText(lines[i]).width
			if(width < w) width = w
		}
		width += 20;
		var height = lines.length * fontSize + 10
		tCtx.canvas.width = width;
		tCtx.canvas.height = height;
		tCtx.font = fontSize + "px Arial";
		for(var i = 0; i < lines.length; i++)
			tCtx.fillText(lines[i], 10, (i+1) * fontSize+5);
		var src = tCtx.canvas.toDataURL();
		e.parentNode.removeChild(e);
		//return 'background: url('+src+') no-repeat;height:'+height + 'px;';
		return "url('"+src+"')";
	}



	var create_fake_element = function( editor, real_el){

		console.log("REAL ATTS: ", real_el.attributes)
		console.log("REAL ATTS STYLE: ", real_el.attributes.style)
		

		var new_fake =  editor.createFakeParserElement( real_el, img_class, obj_kind, true );
		var data = real_el.attributes['data-eventlist']
		try{
			data = JSON.parse(data)
		}catch(e){
			console.log("can't parse element data: " + e)
			return;
		}
		new_fake.attributes.title = data.title;
		console.log("FAKE ATTS: ", new_fake.attributes)
		console.log("FAKE ATTS STYLE: ", new_fake.attributes.style)
		/*
		var style = editor.createTextImage(data.title);
		var s = new_fake.attributes.style;
		new_fake.attributes.style = s ? s+';'+style : style;
		*/
		var imgdata = editor.createTextImage(data.title)
		new_fake.attributes.style ='background-image:'+imgdata;

		return new_fake;
	};

	
	var res = CKEDITOR.plugins.add( plugin_name,
	{
		requires: [ 'dialog', 'fakeobjects' ],
		icons: 'eventlist',
		hidpi: false,
		lang: lang_list,

		onLoad: function()
		{
			var css = 'img.' + img_class +
			'{' +
			'	-moz-box-sizing: border-box;' +
			'	-webkit-box-sizing: border-box;' +
			'	box-sizing: border-box;' +
			'	display: block;' +
			'   background-repeat:no-repeat;' + 
			'	background-image: url(' + this.path + 'images/placeholder.png);' +
			'	border: 1px solid #a9a9a9;' +
			'	width: 100%;' +
			'	height: 90px;' +
			'	margin: 5px 0 10px 0;' +
			'}';
			CKEDITOR.addCss( css );
		},

		init: function( editor )
		{
			var req = 'em' + '[!data-eventlist]' +
				'(' + result_class + ')' /* classes */ +
				'{width,height,background-image}' /* styles */;
			editor.addCommand(command, new CKEDITOR.dialogCommand( command,{ allowedContent: req }));
			editor.ui.addButton( button, {
				label: editor.lang[ plugin_name ].button_label,
				command: command,
				toolbar : 'insert'
			});
			
			var dialog_path = this.path + 'dialogs/' + plugin_name + '.js';
			CKEDITOR.dialog.add( dialog_name, dialog_path );

			//// BUTTTON!!!!!!!!!!!!!!!!
			/*
			editor.on( 'doubleclick', function( e ){
				var element = e.data.element;
				if( element.is('img') && element.data('cke-real-element-type') === obj_kind)
					e.data.dialog = dialog_name;
			});
			*/
			editor.on( 'doubleclick', function( e ){
				console.log(e);
				var element = e.data.element;
				if( element.is('img') && element.data('cke-real-element-type') === obj_kind)
					e.data.dialog = dialog_name;
			});
		},

		afterInit: function( editor ){
			var dataProcessor = editor.dataProcessor;
			var dataFilter = dataProcessor && dataProcessor.dataFilter;
			if(! dataFilter)
				return;
			var elements = {};

			elements[tag_name] = function(el){
				console.log("read", el);
				if( el.classes && el.classes.indexOf( result_class ) !== -1 )
					return create_fake_element( editor, el );
				return null;
			};
			dataFilter.addRules({ elements: elements}, priority);
		}
	});
})();