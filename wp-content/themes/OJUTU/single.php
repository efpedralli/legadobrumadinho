<?php get_header();?>
<?php setPostViews(get_the_ID());?>

<div class="section single-post">
	<div class="content single-post-content grid-70p">
		<div class="single_post_wrapper">
			<?php while (have_posts()) : the_post() ?>
				<div class="the_thumbnail" style="background-image: url('<?php the_post_thumbnail_url();?>')"></div>
				<?php the_title('<h1 class="the_title OS-40-9-3">','<h1>');?>
				<!--div class="the_excerpt OS-25-2-4"><?php the_excerpt(); ?></div-->
				<div class="the_content OS-25-2-4"><?php the_content();?></div>
				<div class="leia-mais grid-2">
					<div class="share">
						<a href="" target="_blank"><img src="" alt=""></a>
					</div>
					<?php the_post_navigation( array(
						'screen_reader_text' => ('Leia mais notícias'),
						'prev_text' => '>',
						'next_text' => '<',

					) );?>
				</div>
			<?php endwhile;?>
			<div class="compartilhar-single">
				<p class="L-31-2-6">Compartilhar:</p>
				<div class="redes">
					<a target="_blank" href="https://www.facebook.com/sharer/sharer.php?u=<?php the_permalink()?>">
						<img class="facebook-noticia" src="/onejutu/imagens/facebook-noticia.svg" alt="">
					</a>
					<a target="_blank" href="http://www.linkedin.com/shareArticle?mini=true&amp<?php the_permalink()?>">
						<img class="linkedin-noticia" src="/onejutu/imagens/linkedin-noticia.svg" alt="">
					</a>
					<a target="_blank" href="https://twitter.com/intent/tweet?url=<?php the_permalink()?>">
						<img class="twitter-noticia" src="/onejutu/imagens/twitter-noticia.svg" alt="">
					</a>
					<a target="_blank" href="https://api.whatsapp.com/send?l=pt_BR&text=<?php the_permalink()?>">
						<img class="whatsapp-noticia" src="/onejutu/imagens/whatsapp-noticia.svg" alt="">
					</a>
					<a target="_blank" href="mailto:?subject=<?php the_title();?>&amp;body=<?php echo get_the_excerpt();?><?php echo the_permalink();?>">
						<img class="email-noticia" src="/onejutu/imagens/email-noticia.svg" alt="">
					</a>
				</div>
			</div>
			<div class="tags-single">
				<p class="L-31-2-6">Tags: <span class="M-25-1-4"> <?php echo get_the_tag_list( $before = '<div class="the_tags box-tag"> ', $sep = ', ', $after = '</div>');?> </span></p>
			</div>
			<!--div class="comentario-single">
				<div>
					<p class="OS-40-9-5 tt-comentario">Deixe um comentário</p>
					<p class="OS-25-1-4 excpt-comentario">O seu endereço de e-mail não será publicado. Campos obrigatórios são marcados com *</p>
				</div>

			</div-->
		</div>
		<div>
			<?php get_sidebar();?>
		</div>
	</div>	
</div>
<?php get_footer();?>
<style>
	.the_title{
		padding: calc(var(--v)*30px) 0 calc(var(--v)*70px);
	}
	.leia-mais{
		display: none;
	}
	.banner-blog{
		background-image: url('/onejutu/imagens/retangulo-blog.png');
		background-size: cover;
		background-position: center;
		width: 100%;
		height: calc(var(--v)*400px);
	}	
	.the_thumbnail{
		width: 100%;
		aspect-ratio: 4/2;
		background-size: cover;
		background-position: center;
		margin: calc(var(--v)*200px) 0 calc(var(--v)*66px) 0;
	}
	.compartilhar-single{
		display: inline-flex;
		align-items: center;
	}
	.facebook-noticia{
		width: calc(var(--v)*29px);
		height: calc(var(--v)*29px);
		margin: 0 calc(var(--v)*18px) 0 calc(var(--v)*62px);
	}
	.linkedin-noticia, .whatsapp-noticia{
		width: calc(var(--v)*26px);
		height: calc(var(--v)*26px);
		margin-right:calc(var(--v)*18px);	
	}
	.twitter-noticia{
		width: calc(var(--v)*30px);
		height: calc(var(--v)*24px);
		margin-right:calc(var(--v)*18px);	
	}
	.email-noticia{
		width: calc(var(--v)*30px);
		height: calc(var(--v)*22px);
	}
	.tags-single{
		padding: calc(var(--v)*62px) 0 calc(var(--v)*118px) 0;
	}
	.tt-comentario{
		padding-bottom: calc(var(--v)*31px);
	}
	.excpt-comentario{
		padding-bottom: calc(var(--v)*50px);
	}
	@media screen and (orientation: portrait){
		.facebook-noticia, .linkedin-noticia, .whatsapp-noticia, .twitter-noticia, .email-noticia{width: calc(var(--h)*30px); aspect-ratio: 1/1; height: unset;}
		.compartilhar-single{display: block;}
		.facebook-noticia{margin: 0 calc(var(--v)*18px) 0 0}
	}
</style>