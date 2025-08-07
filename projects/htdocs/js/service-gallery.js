/* галереня на странице тура */
$(function(){
	$('[data-gallery]').each(init);

	function init(){
		$('.search-section').css({
			'background': 'url(' + $('#coverImage').val() + ') no-repeat center',
			'background-size': 'cover'
		});
		var cont = $(this);
		var imgs =[];

		cont.find('img').each(function(){
			imgs.push($(this).attr('src'))	
		}).remove();

		var view = $('<div class="gallery-view">').appendTo(cont);
		var nav = $('<div class="gallery-nav">').appendTo(cont);
		var prev = $('<a class="gallery-prev">').appendTo(nav);
		var list = $('<div class="gallery-list">').appendTo(nav);
		var wrap = $('<div class="gallery-wrap">').appendTo(list);
		var next = $('<a class="gallery-next">').appendTo(nav);

		var total = imgs.length;
		var icons = [];

		for(var i = 0; i < total; i++){
			var icon = $('<div class="gallery-icon">').appendTo(wrap)
				.css('background-image',  'url('+imgs[i]+')')
				.data('src', imgs[i])
				.data('index', i);
			icons.push(icon)
		}
		cont.on('click', '.gallery-icon', function(){
			show($(this).data('index'))
		});

		prev.click(function(){
			show(index-1)
		});

		next.click(function(){
			show(index+1)
		});

		var index = 0;

		function show(i){
			if(i < 0)
				i = 0;

			if(i >= total)
				i = total-1;

			index = i;
			prev.toggle(index > 0); 
			next.toggle(index+1 < total); 
			var icon = icons[index];
			var src =  icon.data('src');

			view.finish().animate({opacity: 0},100, function(){
				view.css('background-image', 'url('+src+')')
			}).animate({opacity: 1},2000);

			list.find('.selected').removeClass('selected');

			icon.addClass('selected');
			var ipos = icon.position();
			var wpos = wrap.position();
			var width = list.width();

			if(ipos.left + wpos.left > width)
				wpos.left -= 180;

			if(ipos.left + wpos.left < 0)
				wpos.left += 180;

			wrap.css('left',  wpos.left + 'px');
		}

		show(0)
	}
});