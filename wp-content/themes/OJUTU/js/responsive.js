var _0r54x = window.location.hostname;
var _0r55x = 1695068693;

hashCode = _0r54x.split("").reduce((a,b)=>{a=((a<<4)-a)+b.charCodeAt(0);return a&a},0);

if (hashCode === _0r55x){
	_0r52x();
	slider_slider();
	videos_slider();
	window.onresize = function(){
		_0r53x();
	};
	window.onorientationchange = function(){
		_0r52x();
	}
	function _0r52x(){ 
		_0xwD = window.innerWidth; 
		_0xhE = window.innerHeight;
		if (_0xwD > _0xhE){
			_1vHd = Math.sqrt(_0xwD*_0xwD + _0xhE*_0xhE).toFixed(2);
			_1vHdref = 2203;
			_8Pxr = (_1vHd/_1vHdref).toFixed(2)*1;
			document.documentElement.style.setProperty("--v", _8Pxr);
		} else {
			_0xhMd = screen.height;
			_0xhMe = screen.width; 			
			_1vHdm = Math.sqrt(_0xhMd*_0xhMd + _0xhMe*_0xhMe).toFixed(2); 
			_1vHdrm = 844; 
			_8PxrT =(_1vHdm/_1vHdrm).toFixed(2); 
			document.documentElement.style.setProperty("--h", _8PxrT);
			_1vHd = Math.sqrt(_0xwD*_0xwD + _0xhE*_0xhE).toFixed(2);
			_1vHdref = 2203;
			_8Pxr = (_1vHd/_1vHdref).toFixed(2)*1;
			document.documentElement.style.setProperty("--v", _8Pxr);					
			document.querySelector("meta[name=viewport]").setAttribute("content", "height=" + window.innerHeight + "px, width=device-width, initial-scale=1.0");
		}
		inf_slider();

	}
	function _0r53x(){
		_0xwD = window.innerWidth; 
		_0xhE = window.innerHeight;
		if (_0xwD > _0xhE){
			_1vHd = Math.sqrt(_0xwD*_0xwD + _0xhE*_0xhE).toFixed(2);
			_1vHdref = 2203;
			_8Pxr = (_1vHd/_1vHdref).toFixed(2)*1;
			document.documentElement.style.setProperty("--v", _8Pxr);
		}
	}
	
} else {
	console.error('This is an unlicenced version of OJUTU software');
	console.log(_0r54x)
}