<form role="search" method="get" class="blog-busca" action="<?php echo home_url( '/' ); ?>" >
	<div class="busca-wrapper">
		<input class="busca-bar" type="text" placeholder="Pesquisar" value="<?php the_search_query(); ?>" name="s" id="s" />
		<input type="submit" id="busca-botao" value="" />
	</div>
</form>
<style>
.busca-bar{
	border: solid calc(var(--v)*4px) #E73B50;
	width: calc(var(--v)*553px);
	height: calc(var(--v)*63px);
	font-size: calc(var(--v)*24px);
	line-height: calc(var(--v)*45px);
	padding-left: calc(var(--v)*15px);
	font-weight: 600;
	color: #616161;
}
#busca-botao{
	border: none;
	background-color: transparent;
	background-size: cover;
	background-position: center;
	background-repeat: no-repeat;
	background-image: url('/onejutu/imagens/lupa-rosa.svg');
	width: calc(var(--v)*27px);
	height: calc(var(--v)*27px);
	margin-left: calc(var(--v)*-50px);
}
</style>