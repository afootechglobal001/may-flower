<?php include 'config/constants.php';?>
<?php include 'config/functions.php';?>
<!DOCTYPE html
    PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http: //www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html lang="en" xmlns="http://www.w3.org/1999/xhtml">

<head>
    <?php include 'meta.php' ?>
    <title><?php echo $thename ?> | Frequently Asked Questions | Student & Parent Support</title>

    <meta name="keywords"
        content="<?php echo $thename ?>, Mayflower Private School FAQ, junior and secondary school in Ikenne-Remo, best secondary school in Ikenne Ogun State, Mayflower Private School admission enquiry, private secondary school FAQs Ogun State, student support services in Ogun schools, parent guide Mayflower School, schools in Ikenne-Remo Ogun State, quality secondary education in Ogun" />

    <meta name="description"
        content="Find answers to frequently asked questions about <?php echo $thename ?>, a private junior and secondary school located at Way, Ikenne-Remo, Ogun State, Nigeria. Learn more about admissions, academics, school policies, facilities, and student support services." />

    <meta property="og:title" content="<?php echo $thename ?> | Frequently Asked Questions | Student & Parent Support" />
    <meta property="og:image" content="<?php echo $website_url ?>/all-images/plugin-pix/default.jpg" />
    <meta property="og:description"
        content="Get clear and helpful answers about <?php echo $thename ?> — including admissions, academic programs, school life, and student support — to guide parents and students effectively." />

    <meta name="twitter:title" content="<?php echo $thename ?> | Frequently Asked Questions | Student & Parent Support" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:image" content="<?php echo $website_url ?>/all-images/plugin-pix/default.jpg" />
    <meta name="twitter:description"
        content="Explore frequently asked questions about <?php echo $thename ?>, a junior and secondary school in Ikenne-Remo, Ogun State — covering admissions, academics, and general enquiries." />
</head>


<body>
    <?php  include 'header.php'?>

    <section class="other-pages" data-aos="fade-in" data-aos-duration="900">
        <div class="other-pages-back-div">
            <div class="top-title">
                <div class="div-in">
                    <ul>
                        <a href="<?php echo $website_url?>">
                            <li title="Home">Home <i class="bi-caret-right-fill"></i></li>
                        </a>
                        <a href="<?php echo $website_url?>/about">
                            <li title="About Us">Our Teachers</li>
                        </a>
                    </ul>
                </div>
            </div>
            <div class="text-content-div" data-aos="fade-in" data-aos-duration="900">
                <h1 data-aos="fade-in" data-aos-duration="800"><span>Our Teachers</span></h1>
                <p>Welcome to The Everest Top Group Of Schools, where we inspire young minds, foster creativity, and
                    empower students to reach their full potential.</p>

                <?php $callclass->_otherPagesBtn($website_url);?>
            </div>
        </div>
    </section>

    <section class="others-pg-content-div">
        <section class="body-div">
            <div class="body-div-in">
                <div class="main-pages-back-div">
                    <div class="title-div" data-aos="fade-in" data-aos-duration="1200">
                        <div class="top-div">
                            <div><span class="top-title">OUR TEACHERS</span></div>
                            <h2>Meet With Our Teachers</h2>
                            <p>Meet with our dedicated teachers to discuss your child’s progress, ask questions, and
                                explore how we can support their educational journey.</p>
                        </div>
                    </div>

                    <div class="teachers-back-div" id="fetchAllTeachers">
                        <script>
                        _fetchAllTeachers();
                        </script>
                    </div>
                </div>
            </div>
        </section>

        <?php $callclass->_statistics($website_url);?>
        <?php include 'footer.php'?>
    </section>

</body>

</html>