<?php include 'config/constants.php';?>
<?php include 'config/functions.php';?>
<!DOCTYPE html
    PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http: //www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html lang="en" xmlns="http://www.w3.org/1999/xhtml">

<head>
    <?php include 'meta.php'?>
    <title><?php echo $thename?> | Contact Us | Student & Parent Support</title>

    <meta name="keywords"
        content="<?php echo $thename?>, Mayflower Private School contact, junior and secondary school in Ikenne-Remo, Mayflower Private School address, secondary school Ogun State contact, private secondary school enquiries Ogun, school admission enquiry Ikenne-Remo, how to reach Mayflower Private School, schools in Ikenne Ogun State, student support services Ogun schools" />

    <meta name="description"
        content="Contact <?php echo $thename?>, a private junior and secondary school located at Way, Ikenne-Remo, Ogun State, Nigeria. Reach out to us for admission enquiries, school visits, academic information, and general support for parents and students." />

    <meta property="og:title" content="<?php echo $thename?> | Contact Us | Student & Parent Support" />
    <meta property="og:image" content="<?php echo $website_url?>/all-images/plugin-pix/default.jpg" />
    <meta property="og:description"
        content="Get in touch with <?php echo $thename?> in Ikenne-Remo, Ogun State for admissions, school tours, and enquiries about our junior and secondary education programs." />

    <meta name="twitter:title" content="<?php echo $thename?> | Contact Us | Student & Parent Support" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:image" content="<?php echo $website_url?>/all-images/plugin-pix/default.jpg" />
    <meta name="twitter:description"
        content="Contact <?php echo $thename?> today for admission details, visit scheduling, and enquiries about our junior and secondary school programs in Ikenne-Remo, Ogun State." />
</head>


<body>
    <?php  include 'header.php'?>

    <section class="other-pages" data-aos="fade-in" data-aos-duration="900">
        <div class="other-pages-back-div">
            <div class="top-title">
                <div class="div-in">
                    <ul>
                        <a href="<?php echo $website_url?>">
                            <li>Home <i class="bi-caret-right-fill"></i></li>
                        </a>
                        <a href="<?php echo $website_url?>/about">
                            <li>Contact Us</li>
                        </a>
                    </ul>
                </div>
            </div>
            <div class="text-content-div" data-aos="fade-in" data-aos-duration="900">
                <h1 data-aos="fade-in" data-aos-duration="800"><span>Contact Us</span></h1>
                <p>We’d love to hear from you! Whether you’re seeking admission information, want to schedule a school
                    tour, or have general enquiries, our team is ready to assist you.</p>

                <?php $callclass->_otherPagesBtn($website_url);?>
            </div>
        </div>
    </section>



    <section class="others-pg-content-div">
        <div class="menu-btn-div">
            <div class="btn-div-in">
                <button class="menu-btn active-btn" id="next-ikenne" title="IKENNE ADDRESS"
                    onclick="_nextMenuPage('ikenne-hide-div','ikenne');">IKENNE ADDRESS</button>
            </div>
        </div>

        <div id="ikenne-hide-div">
            <section class="contact-hash-bg">
                <div class="bottom-body-div">
                    <div class="contact-div animated zoomIn">
                        <div class="div-in inner-contact">
                            <div class="icon img-div"><img src="all-images/images/email.png"
                                    alt="<?php echo $thename?> Email Address" /></div>

                            <div class="text">
                                <h2>MAIL US</h2>
                                <p>admin@mayflowerprivateschool.com</p>
                            </div>
                        </div>
                    </div>

                    <div class="contact-div animated zoomIn">
                        <div class="div-in inner-contact">
                            <div class="icon img-div"><img src="all-images/images/phone.png"
                                    alt="<?php echo $thename?> Phone Number" /></div>

                            <div class="text">
                                <h2>CALL US</h2>
                                <p>(+234) 806 952 8539</p>
                                <p>(+234) 806 152 8768</p>
                            </div>
                        </div>
                    </div>

                    <div class="contact-div animated zoomIn">
                        <div class="div-in inner-contact">
                            <div class="icon img-div"><img src="all-images/images/location.png"
                                    alt="<?php echo $thename?> Office Address" /></div>

                            <div class="text">
                                <h2>LOCATION</h2>
                                <p>Mayflower Private School, Tai Solarin Way, Ikenne-Remo, Ogun State, Nigeria.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="map-body-div">
                <div class="map-back-div">
                    <iframe allowfullscreen="" class="google-map" 
                        src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d7922.370073917997!2d3.72868!3d6.868418000000001!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x103bd9d3fcddcdfb%3A0x36b8cc166b30ebc7!2sMayflower%20Private%20School!5e0!3m2!1sen!2sus!4v1767419642738!5m2!1sen!2sus">
                    </iframe>
                </div>
            </section>
        </div>

        <section class="body-div">
            <div class="body-div-in">
                <div class="contact-mail-div" data-aos="fade-in" data-aos-duration="800">
                    <div class="inner-div">
                        <div class="div-in">
                            <div class="text_field_container" id="fullName_container">
                                <script>
                                textField({
                                    id: 'fullName',
                                    title: 'Full Name'
                                });
                                </script>
                            </div>

                            <div class="text_field_container" id="email_container">
                                <script>
                                textField({
                                    id: 'email',
                                    title: 'Email Address',
                                    type: 'email'
                                });
                                </script>
                            </div>

                            <div class="text_field_container" id="subject_container">
                                <script>
                                textField({
                                    id: 'subject',
                                    title: 'Subject'
                                });
                                </script>
                            </div>
                        </div>

                        <div class="div-in right-div-in">
                            <div class="text_area_container" id="message_container">
                                <script>
                                textField({
                                    id: 'message',
                                    title: 'Message',
                                    type: 'textarea'
                                });
                                </script>
                            </div>

                            <button class="btn" id="submitBtn" onclick="_sendContactEmail();">Send Mail <i
                                    class="bi-send-check"></i></button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <?php include 'footer.php'?>
    </section>
</body>

</html>