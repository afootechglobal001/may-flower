<?php include 'config/constants.php'; ?>
<?php include 'config/functions.php'; ?>
<!DOCTYPE html
    PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http: //www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html lang="en" xmlns="http://www.w3.org/1999/xhtml">

<head>
    <?php include 'meta.php' ?>
    <title><?php echo $thename ?> | Junior & Secondary School in Ikenne-Remo, Ogun State</title>

    <meta name="keywords"
        content="<?php echo $thename ?>, Mayflower Private School Ikenne, junior secondary school in Ikenne-Remo, senior secondary school in Ogun State, best secondary school in Ikenne Ogun, private secondary school in Ogun State, junior and secondary education in Remo, quality secondary education in Ogun, culturally diverse schools in Nigeria, top private schools in Ikenne-Remo" />

    <meta name="description"
        content="<?php echo $thename ?> is a distinguished private junior and secondary school located at Way, Ikenne-Remo, Ogun State, Nigeria. The school is renowned for its rich cultural heritage and commitment to fostering socio-cultural integration among students from diverse ethnic backgrounds while promoting academic excellence and discipline." />

    <meta property="og:title" content="<?php echo $thename ?> | Junior & Secondary School in Ikenne-Remo" />
    <meta property="og:image" content="<?php echo $website_url ?>/all-images/plugin-pix/default.jpg" />
    <meta property="og:description"
        content="<?php echo $thename ?> stands out as a private junior and secondary school in Ikenne-Remo, Ogun State, known for its cultural heritage, academic excellence, and dedication to unity and national integration." />

    <meta name="twitter:title" content="<?php echo $thename ?> | Junior & Secondary School in Ikenne-Remo" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:image" content="<?php echo $website_url ?>/all-images/plugin-pix/default.jpg" />
    <meta name="twitter:description"
        content="<?php echo $thename ?> provides quality junior and secondary education in Ikenne-Remo, Ogun State, nurturing disciplined students with strong cultural values and academic competence." />
</head>

<body>

    <?php include 'header.php' ?>

    <section class="slide-section">
        <?php include 'slide.php' ?>
        <div class="slide-div">
            <div class="content-back-div">
                <div class="text-content-div" data-aos="zoom-in" data-aos-duration="900">
                    <div>
                        <div class="top-title">
                            <div class="icon"><img src="<?php echo $website_url ?>/all-images/images/bell.png" alt="Bell Icon" /></div><span> <strong>WELCOME TO THE
                                    MAYFLOWER PRIVATE SCHOOL</strong></span>
                        </div>
                    </div>
                    <h1>Nurturing Leaders with</br>#<span id="page-title"></span></h1>

                    <p>Our Mission is to provide continuum of education from primary to tertiary, by creating an environment where staff and corporate culture display the attributes that we challenge our student to imbibe.</p>

                    <div class="btn-div">

                        <button class="btn" title="Apply For Admission"><img src="<?php echo $website_url ?>/all-images/images/graduation.png" alt="Apply For Admission" /> Apply For
                            Admission</button>

                        <button class="btn right-btn" title="Student Portal"><img src="<?php echo $website_url ?>/all-images/images/student.png" alt="Student Portal" /> Student
                            Portal</button>

                        <a href="<?php echo $website_url ?>/portal/parent/login" title="Parent Portal"><button
                                class="btn"><img src="<?php echo $website_url ?>/all-images/images/parents.png" alt="Parent Portal" /> Parent Portal</button></a>
                    </div>
                </div>

                <div class="play-div">
                    <div class="play-btn"></div>
                </div>
            </div>
        </div>

        <script type="text/javascript">
            // List of sentences
            var _CONTENT = [
                "Cultural Heritage",
                "National Unity",
                "Academic Excellence",
                "Moral Discipline",
                "Holistic Development"
            ];

            // Current sentence being processed
            var _PART = 0;
            // Character number of the current sentence being processed 
            var _PART_INDEX = 0;
            // Element that holds the text
            var _ELEMENT = document.querySelector("#page-title");
            // Implements typing effect
            function Type() {
                var text = _CONTENT[_PART].substring(0, _PART_INDEX + 1);
                _ELEMENT.innerHTML = text;
                _PART_INDEX++;

                // If full sentence has been displayed then start to delete the sentence after some time
                if (text === _CONTENT[_PART]) {
                    clearInterval(_INTERVAL_VAL);
                    setTimeout(function() {
                        _INTERVAL_VAL = setInterval(Delete, 2);
                    }, 5000);
                }
            }
            // Implements deleting effect
            function Delete() {
                var text = _CONTENT[_PART].substring(0, _PART_INDEX - 1);
                _ELEMENT.innerHTML = text;
                _PART_INDEX--;

                // If sentence has been deleted then start to display the next sentence
                if (text === '') {
                    clearInterval(_INTERVAL_VAL);

                    // If last sentence then display the first one, else move to the next
                    if (_PART == (_CONTENT.length - 1))
                        _PART = 0;
                    else
                        _PART++;
                    _PART_INDEX = 0;

                    // Start to display the next sentence after some time
                    setTimeout(function() {
                        _INTERVAL_VAL = setInterval(Type, 50);
                    }, 100);
                }
            }
            // Start the typing effect on load
            _INTERVAL_VAL = setInterval(Type, 50);
        </script>
    </section>

    <section class="index-content-div">
        <div class="event-body-div">
            <div class="event-body-div-in" id="fetchindexUpcomingEvent">
                <script>
                    _fetchindexUpcomingEvent();
                </script>
            </div>
        </div>


        <section class="body-div">
            <div class="body-div-in">
                <div class="main-pages-back-div">
                    <div class="about-div">
                        <div class="image-back-div">
                            <div class="img-div" data-aos="fade-up" data-aos-duration="1400">
                                <img src="<?php echo $website_url ?>/all-images/body-pix/about.jpg"
                                    alt="About <?php echo $thename ?>" />
                            </div>
                            <div class="image-lay-text-div">
                                <div class="icon-div">
                                    <img src="<?php echo $website_url ?>/all-images/images/icon.png" alt="About Us" />
                                </div>

                                <div class="text-div">
                                    <h3>MS. CORIN SOLARIN</h3>
                                    <p>Proprietor</p>
                                </div>
                            </div>
                        </div>

                        <div class="content-div" data-aos="flip-in" data-aos-duration="1400">
                            <div><span class="top-text">ABOUT US</span></div>
                            <h2>Welcome to <span><?php echo $thename ?></span></h2>
                            <p>
                                Mayflower Private School stands out among its contemporaries as a school with a rich cultural heritage. It is no gain saying that predominantly, Mayflower School was established to propagate and ensure the socio-cultural integration of the diverse Nigeria nation in terms of ethnic groupings. From inception in 1956.
                            </p>

                            <p>Our Mission is to provide continuum of education from primary to tertiary, by creating an environment where staff and corporate culture display the attributes that we challenge our student to imbibe.</p>

                            <div class="feature-back-div">
                                <div class="feature-item">
                                    <div class="icon-div">
                                        <img src="<?php echo $website_url ?>/all-images/images/dormitory.png"
                                            alt="Feature Icon" />
                                    </div>
                                    <div class="text-div">
                                        <h3>Standard school facilities</h3>
                                        <p>This is a short description elaborating the service you have mentioned above.</p>
                                    </div>
                                </div>

                                <div class="feature-item">
                                    <div class="icon-div">
                                        <img src="<?php echo $website_url ?>/all-images/images/pharmacy.png"
                                            alt="Feature Icon" />
                                    </div>
                                    <div class="text-div">
                                        <h3>School Dispensary</h3>
                                        <p>We have fully equipped dispensary to cater for your children's health</p>
                                    </div>
                                </div>
                            </div>

                            <a href="<?php echo $website_url ?>/about" title="Read More">
                                <button class="btn" title="Read More">Read More <img src="<?php echo $website_url ?>/all-images/images/next-button.png" alt="Arrow Icon"></button></a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="body-div net-bg-br">
            <div class="body-div-in">
                <div class="main-pages-back-div">
                    <div class="about-div" data-aos="fade-in" data-aos-duration="1400">
                        <div class="content-div">
                            <div><span class="top-text">OUR CORE VALUES</span></div>
                            <h2>Exploring Our Status <span>#Values</span></h2>
                            <p>Explore our status values to learn about the guiding principles that shape our approach
                                to education and community.</p>

                            <div class="progress-back-div">
                                <div class="progress-container">
                                    <div class="progress-item">
                                        <span class="title">Case study success</span>
                                        <div class="progress-bar">
                                            <div class="progress-per" data-text="90">90</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="progress-container">
                                    <div class="progress-item">
                                        <span class="title">Happy student</span>
                                        <div class="progress-bar">
                                            <div class="progress-per" data-text="75">75</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="progress-container">
                                    <div class="progress-item">
                                        <span class="title">Engaging</span>
                                        <div class="progress-bar">
                                            <div class="progress-per" data-text="93">93</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="progress-container">
                                    <div class="progress-item">
                                        <span class="title">Student Community</span>
                                        <div class="progress-bar">
                                            <div class="progress-per" data-text="63">63</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="image-back-div">
                            <div class="img-div" data-aos="fade-in" data-aos-duration="1200">
                                <img src="<?php echo $website_url ?>/all-images/body-pix/values.jpg"
                                    alt="<?php echo $thename ?> Values" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <script>
                _progressBar();
            </script>
        </section>

        <section class="body-div net-bg-tr">
            <div class="body-div-in">
                <div class="main-pages-back-div">
                    <div class="title-div" data-aos="fade-in" data-aos-duration="1200">
                        <div class="top-div">
                            <div><span class="top-title">OUR CLASSES</span></div>
                            <h2>Our Popular Classes </h2>
                            <p>Explore our most sought-after classes designed to inspire and engage. Join us and
                                discover a world of learning opportunities!"</p>
                        </div>

                        <div class="carousel-title-btn-div">
                            <button class="button" title="Previous" id="js-carousel__prev_1"><i
                                    class="bi-chevron-double-left"></i></button>
                            <button class="button" title="Next" id="js-carousel__next_1"><i
                                    class="bi-chevron-double-right"></i></button>
                        </div>
                    </div>

                    <div class="main-gallery-back-div">
                        <div class="cg-carousel">
                            <div class="cg-carousel__container" id="js-carousel_1">
                                <div class="cg-carousel__track js-carousel__track" id="fetchIndexClassGallery">
                                    <script>
                                        _fetchIndexClassGallery();
                                    </script>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <script>
                window['carousel_options_1'] = ({
                    items: 4,
                    margin: 30,
                    loop: true,
                    dots: true,
                    autoplayHoverPause: true,
                    smartSpeed: 650,
                    autoplay: true,
                    breakpoints: {
                        700: {
                            slidesPerView: 2,
                        },
                        1000: {
                            slidesPerView: 3,
                        },
                        1300: {
                            slidesPerView: 4,
                        }

                    }
                });
            </script>
        </section>


        <section class="body-div net-bg-bl">
            <div class="body-div-in">
                <div class="main-pages-back-div">
                    <div class="faq-back-div">
                        <div class="left-image-div" data-aos="fade-in" data-aos-duration="1200">
                            <img src="<?php echo $website_url ?>/all-images/body-pix/faq.jpg"
                                alt="<?php echo $thename ?> Frequently Asked Question" />
                        </div>

                        <div class="right-container" data-aos="fade-up" data-aos-duration="1200">
                            <div class="faq-title">
                                <div><span class="top-title">FAQ</span></div>
                                <h2>Frequently Asked <span>Questions</span></h2>
                            </div>
                            <div class="faq-toggle-back" id="fetchIndexFaq">
                                <script>
                                    _fetchIndexFaq();
                                </script>
                                <div class="content-loading-div">
                                    <img src="<?php echo $website_url ?>/all-images/images/spinner.gif" alt="Loading" />
                                </div>
                            </div>
                            <a href="<?php echo $website_url ?>/faq" title="Read More FAQ">
                                <button class="btn" title="Read More FAQ">Read More FAQ
                                    <img src="<?php echo $website_url ?>/all-images/images/next-button.png" alt="Arrow Icon"></button></a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="body-div testimonial-bg">
            <div class="body-div-in">
                <div class="main-pages-back-div">
                    <div class="testimonial-title" data-aos="fade-in" data-aos-duration="1200">
                        <div class="top-div">
                            <div><span class="top-title">TESTIMONIALS</span></div>
                            <h2>What Our Students <span>Say's</span></h2>
                            <p>Our students share their experiences, highlighting the engaging lessons and strong
                                friendships that make our school a special place to learn and grow.</p>
                        </div>
                        <button class="btn" title="Share Your Testimony" onclick="_getForm('testimonial-form');">Share
                            Your Testimony <img src="<?php echo $website_url ?>/all-images/images/next-button.png" alt="Arrow Icon"></button>
                    </div>

                    <div class="testimonial-back-div">
                        <div class="cg-carousel">
                            <div class="cg-carousel__container" id="js-carousel_2">
                                <div class="cg-carousel__track js-carousel__track" id="fetchAllTestimony">
                                    <script>
                                        _fetchAllTestimony();
                                    </script>

                                    <div class="content-loading-div">
                                        <img src="<?php echo $website_url ?>/all-images/images/spinner.gif"
                                            alt="Loading" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="test-carousel-btn-div">
                        <button class="btn" title="Previous" id="js-carousel__prev_2"><i
                                class="bi-chevron-double-left"></i></button>
                        <button class="btn" title="Next" id="js-carousel__next_2"><i
                                class="bi-chevron-double-right"></i></button>
                    </div>
                </div>
            </div>
            <script>
                window['carousel_options_2'] = ({
                    items: 4,
                    margin: 30,
                    loop: true,
                    dots: true,
                    autoplayHoverPause: true,
                    smartSpeed: 650,
                    autoplay: true,
                    breakpoints: {
                        700: {
                            slidesPerView: 2,
                        },
                        900: {
                            slidesPerView: 2,
                        },
                        1300: {
                            slidesPerView: 3,
                        }

                    }
                });
            </script>
        </section>

        <section class="body-div net-bg-br">
            <div class="body-div-in">
                <div class="main-pages-back-div">
                    <div class="title-div" data-aos="fade-in" data-aos-duration="1200">
                        <div class="top-div">
                            <div><span class="top-title">LATEST INSIGHTS</span></div>
                            <h2>Latest News & Blog </h2>
                            <p>Stay updated with our latest news and blog posts, where we share important announcements,
                                insights, and exciting updates from our school community.</p>
                        </div>
                        <a href="<?php echo $website_url ?>/blog/" title="Explore All Blogs">
                            <button class="btn" title="Explore All Blogs">Explore All Blogs
                                <img src="<?php echo $website_url ?>/all-images/images/next-button.png" alt="Arrow Icon"></button></a>
                    </div>

                    <div class="blog-back-div" id="fetchIndexBlog">
                        <script>
                            _fetchIndexBlog();
                        </script>

                        <div class="content-loading-div">
                            <img src="<?php echo $website_url ?>/all-images/images/spinner.gif" alt="Loading" />
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="body-div net-bg-tr">
            <div class="body-div-in">
                <div class="main-pages-back-div">
                    <div class="about-div" data-aos="fade-in" data-aos-duration="1400">
                        <div class="content-div facebook-content-div">
                            <div><span class="top-text">FROM OUR COMMUNITY</span></div>
                            <h2>Life at <span>Mayflower Private School</span></h2>

                            <p>
                                Our Facebook updates give you a real-time glimpse into daily life at
                                Mayflower Private School — from classroom activities and academic
                                milestones to sports, events, and celebrations.
                            </p>

                            <ul>
                                <li>📚 Classroom learning & academic activities</li>
                                <li>🎓 School events, assemblies & graduations</li>
                                <li>⚽ Sports, clubs & extracurriculars</li>
                                <li>🎉 Celebrations and student achievements</li>
                            </ul>

                            <a href="https://www.facebook.com/mayflowerps" target="_blank">
                                <button class="btn" title="Follow Us on Facebook">Follow Us on Facebook 
                                    <img src="<?php echo $website_url ?>/all-images/images/next-button.png" alt="Follow Us on Facebook">
                                </button>
                            </a>
                        </div>

                        <div class="image-back-div">
                            <iframe src="https://www.facebook.com/plugins/page.php?href=https%3A%2F%2Fwww.facebook.com%2Fmayflowerps&amp;tabs=timeline&amp;width=500&amp;height=500&amp;small_header=false&amp;adapt_container_width=true&amp;hide_cover=false&amp;show_facepile=true&amp;appId" width="100%" height="500" style="border:none;overflow:hidden" scrolling="no" frameborder="0" allowfullscreen="true" allow="autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share"></iframe>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <?php $callclass->_statistics($website_url); ?>
        <?php include 'footer.php' ?>
    </section>
</body>

</html>