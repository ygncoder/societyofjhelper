<?php get_header(); ?>

<!-- custom css for custom template  -->
<style>
body{
	background-color: #F6F7F5;
}
.grid-container{
	display: grid;
	grid-template-columns: repeat(4, 1fr);
	text-align: center;
	gap: 7px;
	padding: 20px;
}
	
@media (max-width: 1200px) {
	.grid-container {
		grid-template-columns: repeat(3, 1fr); /* 3 columns */
	}
}
@media (max-width: 900px) {
	.grid-container {
		grid-template-columns: repeat(2, 1fr); /* 2 columns */
	}
}
@media (max-width: 600px) {
	.grid-container {
		grid-template-columns: 1fr; /* 1 column */
		padding:0px !important;
	}
}

.custom-page-header{
	text-align: center;
}
.custom-page-header h4{
	font-weight: bold;
}
.container-grid {
    background: white;
    position: relative;
    width: auto;
    height: 300px;
    padding: 40px 1px;
    margin: 5px;
}

.first-text{
   font-size: 30px;
   margin: 25px;
}

.hover-text{
	color: white;
}
	
.hover-big-text{
	font-size:40px;
}

.image {
  display: block;
  width: 100px;
  height: auto;
  margin: auto;
}

.overlay {
  position: absolute;
  top: 0;
  bottom: 0;
  left: 0;
  right: 0;
  height: 100%;
  width: 100%;
  opacity: 0;
  transition: 1s ease;
  background-color: #88BE52;
  display: flex;
  align-items: center;
  justify-content: center;
}

.container-grid:hover .overlay {
  opacity: 1;
  transition: 1s ease;
}

.text {
  color: white;
  font-size: 20px;
  position: absolute;
  top: 50%;
  left: 50%;
  -webkit-transform: translate(-50%, -50%);
  -ms-transform: translate(-50%, -50%);
  transform: translate(-50%, -50%);
  text-align: center;
}

.custom-pagination{
	justify-content: center;
	display: flex;
	font-weight: bold;
}

.custom-pagination .page-numbers {
    padding: 2px 11px;
    margin: 2px;
}

.page-numbers{
	color: black !important;
}

.custom-pagination .current {
    background-color: #88BE52;
	color: white !important;
    padding: 2px 11px;
    margin: 2px;
    border-radius: 19px;
 
}
</style>


<div class="si-container">

	<div id="primary" class="content-area">

		<?php do_action( 'sinatra_before_content' ); ?>

		<main id="content" class="site-content" role="main"<?php sinatra_schema_markup( 'main' ); ?> >

			<div class="custom-page-header">
				<h4>Relax and Learn With Flash Card</h4>
			</div>
			<!-- start grid  -->
			<div class="grid-container"> 
			<?php
						$paged = ( get_query_var('paged') ) ? get_query_var('paged') : 1;
						$args = array(  
									'post_type' => 'flash-card',
									'post_status' => 'publish',
									'order' => 'ASC',
									'orderby' => 'id',
									'paged' => $paged, 
								);
						$loop = new WP_Query( $args );
						if ( $loop->have_posts() ) :
								while ( $loop->have_posts() ) :
										$loop->the_post();
								?>
									<!-- html section  -->
									<div class="container-grid">
										<img src="<?php echo the_field('image') ?>" alt="Avatar" class="image">
										<p class="first-text"><?php echo the_field('text_one') ?></p>
										<div class="overlay">
											<p class="hover-text">
												<span class="hover-big-text"><?php echo the_field('text_one') ?></span>
												
												<br>
												<?php echo the_field('text_two') ?>
												<br>
												<?php echo the_field('text_three') ?>
												<br>
												<br>
												<?php echo the_field('text_four') ?>
												
											</p>
										</div>
									</div>

								<?php		
								endwhile;
								?>
								</div>  <!-- end grid -->
								<!-- pagination -->
								<div class="custom-pagination"> 
									<?php
									
									// Custom pagination
									echo paginate_links( array(
										'total' => $loop->max_num_pages,
										'current' => $paged,
										'format' => '?paged=%#%',
										'show_all' => false,
										'type' => 'plain',
										'end_size' => 2,
										'mid_size' => 1,
										'prev_next' => true,
										'prev_text' => sprintf( '<i></i> %1$s', __( '<', 'text-domain' ) ),
										'next_text' => sprintf( '%1$s <i></i>', __( '>', 'text-domain' ) ),
										'add_args' => false,
										'add_fragment' => '',
									) );
								
				else :
					get_template_part( 'template-parts/content/content', 'none' );
				endif;
				
				// Reset post data
				wp_reset_postdata();
					?>
			</div>
		</main><!-- #content .site-content -->

		<?php do_action( 'sinatra_after_content' ); ?>

	</div><!-- #primary .content-area -->

	<!-- <?php do_action( 'sinatra_sidebar' ); ?> -->

</div>
<?php the_content(); 

get_footer();



