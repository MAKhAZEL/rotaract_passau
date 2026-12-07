
<?php get_header(); ?>
/*
Template Name: Incoming Board
*/


<h1 style="color:red;font-size:80px;">
THIS IS INCOMINGBOARD.PHP
</h1>

<section id="board" class="board-member left">

    <div class="board-image">
        <img src="<?php echo get_template_directory_uri(); ?>/images/board.members/Hazel.png" alt="Hazel Mbira">
        <h3>Website Manager</h3>
    </div>

    <div class="board-info">
        <h2>Hazel Mbira</h2>

        <p>
            Passionate about creating opportunities for young professionals
            while leading the club through impactful community projects.
        </p>
    </div>

</section>


<section class="board-member right">

    <div class="board-image">
        <img src="<?php echo get_template_directory_uri();?>/images/board.members/Hazel.png" alt="Hazel Mbira">
        <h3>President</h3>
    </div>

    <div class="board-info">
        <h2>Emma Hermann</h2>

        <p>
            Passionate about strengthening friendships, community service,
            and creating meaningful experiences for every Rotaractor.
        </p>
    </div>

</section>

<?php get_footer(); ?>