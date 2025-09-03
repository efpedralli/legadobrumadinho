<div class="cookies" id="cookie">
	<div class="conteudos" id="cookies-wrapper">
		<div>
			<p>COOKIES ATIVADOS</p>
			<p>Usamos cookies para melhorar sua navegação em nosso site. Para maiores detalhes acesse a nossa <a href="/politica-de-privacidade">política de privacidade.</a></p>
		</div>
		<div>
			<button class="" id="button-cookies" onclick="aceite()">ENTENDI</button>
		</div>
	</div>
</div>

<script type="text/javascript">
	function aceite(){
		document.cookie = "aceito=OK";
		document.getElementById('cookie').style.display = 'none';
	}
</script>


<?php if (!isset($_COOKIE['aceito'] == 'OK') { ?>	
	<style>
		#cookie{display: none !important}
	</style>

<?php } else { ?>	
	<style>
		#cookie{display: block}
	</style>
	<?php }  ?>

	<style>
		.cookies{
			position: fixed;
			z-index: 9999;
			bottom:0;
			}
	</style>