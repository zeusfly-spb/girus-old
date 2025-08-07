

$(function(){
	// 0 1 2 3 4 5 6 7 8 9  10 11
	// h h : m m - h h : m  m 
	$(document).on('keydown', '[data-digits]', function(e){
		var elem  = $(this), val  =  elem.val(), pos = this.selectionStart;
		switch(e.keyCode){
			case 9: //tab
				return;
			case 39: //right
				setCursor(this, pos = moveRight(pos, val));
				break;
			case 37: //left
				if(pos > 0) setCursor(this, pos = moveLeft(--pos, val))
				break;
			case 46: //del
				if(pos < val.length && isDigit(val.substr(pos, 1))){
					elem.val(val = replaceChar(val, '0', pos))
					setCursor(this, pos = moveRight(pos, val));
				}
				break;
			case 8: //backspace
				if(pos > 0){
					if(isDigit(val.substr(--pos, 1)))
						elem.val(val = replaceChar(val, '0', pos))
					setCursor(this, pos = moveLeft(pos, val))
				}
				break;
			default: // digits
				if(pos < val.length && isDigit(e.key) && isDigit(val.substr(pos, 1))){
					elem.val(val = replaceChar(val, e.key, pos))
					setCursor(this, pos = moveRight(pos, val));
				}else{
					//console.log(e.keyCode)
				}
				break;
		}
		e.preventDefault();
	})
	$(document).on('keypress keyup drop paste', '[data-digits]', function(e) {
		e.preventDefault();
	})
	$(document).on('focus click', '[data-digits]', function(evt){
		var e = $(this); 
		if(e.val() == ''){ 
			evt.preventDefault()
			e.val(e.attr('data-digits'))
			var self = this;
			setTimeout(function(){
				setCursor(self, 0);
			}, 0)
		}
	})
	$(document).on('blur', '[data-digits]', function() {
		var e = $(this); 
		if(e.val() == e.attr('data-digits'))
			e.val('')
	})

	function isDigit(s){
		return('0' <= s && s <= '9');
	}
	function moveRight(pos, val){
		while(++pos < val.length && !isDigit(val.substr(pos, 1)));
		return pos;
	}
	function moveLeft(pos, val){
		while(pos > 0  && !isDigit(val.substr(pos-1, 1))) pos--;
		return pos;
	}

	function replaceChar(val, char, pos){
		return val.substr(0, pos) + char +  val.substr(pos+1)
	}
	function setCursor(elem, pos) {
		if('createTextRange' in elem){
			var range = elem.createTextRange();
			range.move('character', pos);
			range.select();
			return;
		}
		if('selectionStart' in elem) {
			elem.focus();
			elem.setSelectionRange(pos, pos);
			return;
		}
		elem.focus();
	}
})
