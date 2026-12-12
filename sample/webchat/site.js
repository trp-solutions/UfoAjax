/*
UfoAjax is licensed under the Apache License 2.0 license
https://github.com/trp-solutions/UfoAjax/blob/main/LICENSE
*/

Ufo.websocket_callback("chat", function(msg) {
	const d = new Date();
	const box = document.getElementById("message");
	box.textContent += d.getHours()+":"+d.getMinutes()+" "+msg+"\n";
});

Ufo.callback_functions.ws_connect = function(host, port, auth) {
	Ufo.websocket_connect(host, port, auth);
};
