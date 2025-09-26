<?php  require_once('Config/connection.php') ;   
include "header.php" ?>

        <!--  PAGE HEADING -->

        <section class="page-header" data-stellar-background-ratio="1.2">

            <div class="container">

            <div class="row">

<div class="col-sm-12 text-center">

    <h3 style="transition: transform 0.3s ease; display: inline-block;"
        onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'">
        Gallery Layout
    </h3>

    <p class="page-breadcrumb">
        <u><a href="#">Home</a></u> / Gallery Layout
    </p>

</div>

</div> <!-- end .row -->

            </div> <!-- end .container  -->

        </section> <!-- end .page-header  -->

        <!--  GALLERY CONTENT  -->

       <section class="section-content-block section-secondary-bg">

            <div class="container">
            <div class="row section-heading-wrapper">

<div class="col-md-12 col-sm-12 text-center">
    <h2 class="section-heading" 
        style="transition: transform 0.3s ease; display: inline-block;"
        onmouseover="this.style.transform='scale(1.1)'" 
        onmouseout="this.style.transform='scale(1)'">
        <span>Photo</span> Gallery
    </h2>
    
    <p class="section-subheading">
        Campaign photos of different parts of the world and our prestigious voluntary work.
    </p>
    
    <p style="font-size: 16px; color: #555; line-height: 1.6; margin-top: 20px;">
        Our gallery is a collection of meaningful moments captured during various campaigns held across the globe. 
        Each photo tells a story of dedication, compassion, and the efforts to make a positive impact on communities in need.
    </p>
    
    <p style="font-size: 16px; color: #555; line-height: 1.6;">
        Whether it's delivering essential resources in remote areas, organizing blood donation drives, 
        or providing medical support to those in crisis, these photos reflect the heart and mission of our work. 
        Through this gallery, we aim to showcase the significant contributions of our volunteers and donors.
    </p>
    
    <p style="font-size: 16px; color: #555; line-height: 1.6;">
        Explore the moments captured through our lens, and witness how small actions can create a lasting change. 
        Each image is a testament to the strength and unity of people coming together for a cause.
    </p>
</div> <!-- end .col-sm-10  -->

</div> <!-- end .row -->


            </div> <!--  end .container -->

            <section style="background-color: #f0f4f7; padding: 20px;">
    <div class="container wow fadeInUp" style="border-radius: 15px; overflow: hidden; background-color: #fff; padding: 20px;">

        <div class="row no-padding-gallery">
            <?php
            $sql = "SELECT * FROM gallery";
            $result = mysqli_query($conn, $sql);
            while ($rows = mysqli_fetch_assoc($result)) {
                $image = $rows['G_Name'];
            ?>
                <div class="col-md-3 col-sm-6 gallery-container" style="margin-bottom: 20px;">
                    <?php echo "<a class='gallery-light-box' data-gall='myGallery' href='../images/$image'>"; ?>
                        <figure class="gallery-img" style="margin: 0; border-radius: 15px; overflow: hidden;">
                            <?php echo "<img src='../images/$image' style='border-radius: 15px; width: 100%; height: 250px; object-fit: cover;' />"; ?>
                        </figure> <!-- end .gallery-img -->
                    </a> <!-- end .gallery-light-box -->
                </div><!-- end .col-md-3 -->
            <?php 
            }
            ?>
        </div> <!-- end .row -->
    </div><!-- end .container -->
</section> <!-- end .section-content-block -->



<?php include('footer.php'); ?>

<!-- Back To Top Button  -->

<a id="backTop">Back To Top</a>




