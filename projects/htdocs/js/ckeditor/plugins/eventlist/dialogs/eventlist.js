/* https://sourcesup.renater.fr/wiki/chainedit/ckeditor_iframe_dialog_plugin */
(function()
{
	var plugin_name = 'eventlist';

	CKEDITOR.dialog.add( plugin_name, function( editor )
	{
		var result_class = 'site_' + plugin_name + '_anchor';
		var img_class = 'cke_' + plugin_name;
		var obj_kind = plugin_name;
		var data_attr = 'data-eventlist';
		var tag_name = 'em';
		var inner_text = 'MAP';
		var lang = editor.lang[ plugin_name ];
		// map configs
		var zoom_max = 17; // yandex
		var zoom_min = 1;

		var commit = function( styles, attrs ){
			var value = this.getValue();

			if( this.id === 'width' || this.id === 'height' )
				styles[ this.id ] = value;
			else if( this.id === 'lat' || this.id === 'lon' )
				value = value.replace( ',', '.' );
			
			attrs[ '_' + this.id ] = value;
		};

		var load = function( cfg ){
			this.setValue( cfg[ '_' + this.id ] );
		};

		var validate_zoom = function( value ){
			var value = this.getValue();
			if(! value.match( /^\d+$/ ))
				return lang.inc_zoom;
			if( value < zoom_min || value > zoom_max )
				return lang.inc_zoom;
			return true;
		};
		

		
		var ifw = null;
		var currentData = null;

		var dialog =
		{
			title: lang.title,
			minWidth : 800, 
			minHeight : 600,
			contents : [ {
				id : 'iframe', label : '', title : '', expand : true, padding : 0,
				elements : [ {
					type: 'iframe',
					width: 800,
					height:600,
					src: '/admin/preset/form',
					onContentLoad: function(){
						var frameId = "iframe";
						var iframe = document.getElementById( this._.frameId );
						ifw = iframe.contentWindow;
						console.log('setup', currentData)
						ifw.setEventlistData(currentData);
					}
				}]
			}],
	

			onShow: function()
			{
				//this.fake = this.node = null;
				var node = this.getSelectedElement();
				console.log(node);
				currentData = {};

				
				/*
				if( node && node.data('cke-real-element-type') === obj_kind ){
					this.fake = fake;
					this.node = editor.restoreRealElement( fake );
					currentData = JSON.parse( this.node.getAttribute( data_attr ) )
				}else{
					currentData = {};
				}
				console.log('show', currentData)
				*/
			},

			
			onOk: function(){

				var data = ifw.getEventlistData();
				var title = data.title;

				var attrs = {
					'data-eventlist': JSON.stringify( data ),
					'contenteditable':"false",
					'tabindex':'-1',
					'draggable':'true'
				}
				var style = {
					'white-space':'pre',
					'display':'block',
					'border':'1px solid black',
				} 
								



				var node = editor.document.createElement( 'div', {attributes: attrs, styles:style});
				node.appendHtml( title);

				if( this.node ){
					node.replace( this.node );
					editor.getSelection().selectElement( node );
				}else{
					editor.insertElement( node);
				}


				/*
				console.log('onOk');
				var node;
				if(this.fake ){
					node = this.node;
				}else{
					var html =
						'<cke:' + tag_name + '>' +
							inner_text +
						'</cke:' + tag_name + '>';
					node = CKEDITOR.dom.element.createFromHtml( html, editor.document );
					node.addClass( result_class );
				}
					

				var data = ifw.getEventlistData();
				var attrs = {}
				attrs.title = data.title;
				data =  JSON.stringify( data );
				console.log("GET DATA: ", data)
				node.$.setAttribute( data_attr, data);

				

				var new_fake = editor.createFakeElement( node, img_class, obj_kind, true);

				attrs.style =  'background-image:'+	editor.createTextImage(attrs.title);
				new_fake.setAttributes( attrs );



				//new_fake = editor.document.createElement( 'button', { attributes: {'contenteditable':'false'},styles:{'white-space':'pre','display':'block'} } );
				//new_fake.appendText('test\nqwerty');

				// save
				if( this.fake_image ){
					new_fake.replace( this.fake );
					editor.getSelection().selectElement( new_fake );
				}else{
					editor.insertElement( new_fake );
				}
				*/
			}
		};
		return dialog;
	});
})();
