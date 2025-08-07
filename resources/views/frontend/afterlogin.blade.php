<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/fontawesome-all.min.css">
    <link rel="stylesheet" href="assets/plugins/revolution/css/revolution-slider.css">
    <link rel="stylesheet" href="assets/plugins/revolution/css/slider.css">
 
    <link rel="stylesheet" href="assets/css/style.css">

    <title>Working Space HTML Website Template</title>
</head>



<body>

    <div id="home" class="container-fluid">

        <!--  ************************* Header Starts Here ************************** -->
        <header>
            <div class="row">
                <div class="header-top">
                    <div class="container">
                        <div class="row">
                            <div class="col-sm-4">
                                <img src="assets/images/logo.png" alt="Logo">
                            </div>
                            <div class="col-sm-8">
                                <ul>
                                    <li><a class="js-scroll-trigger" href="#home">Home</a></li>
                                    <li><a class="js-scroll-trigger" href="#about-us">About Us</a></li>
                                    <li><a class="js-scroll-trigger" href="#meeting-room">Gallery</a></li>
                                    <li><a class="js-scroll-trigger" href="#pricing">Pricing</a></li>
                                    <li><a class="js-scroll-trigger" href="">
                                    @if(Auth::check())
                    <form action="{{ route('logout') }}" method="POST" style="background-color: transparent; border: none;">
                    @csrf
                    <button type="submit" style="background-color: transparent; border: none; color:gray; font-size: 16px;">Logout</button>
                    </form>
                    @endif

                                    </a></li>
                                    
                                    
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        <!-- ######## Header End ####### -->

        <!--  ************************* Slider Starts Here ************************** -->
        <section class="slider">

            <!--Main Slider-->
            <div class="main-slider" data-start-height="600" data-slide-overlay="yes">

                <div class="tp-banner-container">
                    <div class="tp-banner">
                        <ul>
                            <li data-transition="fade" data-slotamount="1" data-masterspeed="1000" data-thumb="assets/images/slider/slider_01.jpg.jpg" data-saveperformance="off" data-title="Awesome Title Here">
                                <img src="assets/images/slider/slider_01.jpg" alt="" data-bgposition="center top" data-bgfit="cover" data-bgrepeat="no-repeat">
                                <div class="overlay-layer"></div>
                                <div class="tp-caption sft sfb tp-resizeme" data-x="center" data-hoffset="0" data-y="center" data-voffset="-70" data-speed="1500" data-start="0" data-easing="easeOutExpo" data-splitin="none" data-splitout="none" data-elementdelay="0.01" data-endelementdelay="0.3" data-endspeed="1200" data-endeasing="Power4.easeIn">
                                    <div class="sub-title alterternate">Welcome to Business Space!</div>
                                </div>

                                <div class="tp-caption sft sfb tp-resizeme" data-x="center" data-hoffset="0" data-y="center" data-voffset="-20" data-speed="1500" data-start="500" data-easing="easeOutExpo" data-splitin="none" data-splitout="none" data-elementdelay="0.01" data-endelementdelay="0.3" data-endspeed="1200" data-endeasing="Power4.easeIn">
                                    <h2 class="medium-title">Coworking Space for Professionals</h2>
                                </div>

                                <div class="tp-caption sft sfb tp-resizeme" data-x="center" data-hoffset="0" data-y="center" data-voffset="30" data-speed="1500" data-start="1000" data-easing="easeOutExpo" data-splitin="none" data-splitout="none" data-elementdelay="0.01" data-endelementdelay="0.3" data-endspeed="1200" data-endeasing="Power4.easeIn">
                                    <div class="sub-title white-text">Fully Furnished, Superfast Internet, Meeting Rooms, Lockers</div>
                                </div>

                                <div class="tp-caption sfb sfb tp-resizeme" data-x="center" data-hoffset="0" data-y="center" data-voffset="90" data-speed="1500" data-start="1500" data-easing="easeOutExpo" data-splitin="none" data-splitout="none" data-elementdelay="0.01" data-endelementdelay="0.3" data-endspeed="1200" data-endeasing="Power4.easeIn"><a href="contact.html" class="theme-btn btn-style-one">Book a Seat Now</a> &ensp; <a href="contact.html" class="theme-btn btn-style-two">View Pricing</a></div>

                            </li>

                            <li data-transition="fade" data-slotamount="1" data-masterspeed="1000" data-thumb="assets/images/slider/slider_02.jpg" data-saveperformance="off" data-title="Awesome Title Here">
                                <img src="assets/images/slider/slider_02.jpg" alt="" data-bgposition="center top" data-bgfit="cover" data-bgrepeat="no-repeat">
                                <div class="overlay-layer"></div>
                                <div class="tp-caption sft sfb tp-resizeme" data-x="center" data-hoffset="0" data-y="center" data-voffset="-70" data-speed="1500" data-start="0" data-easing="easeOutExpo" data-splitin="none" data-splitout="none" data-elementdelay="0.01" data-endelementdelay="0.3" data-endspeed="1200" data-endeasing="Power4.easeIn">
                                    <div class="sub-title alterternate">Welcome to Business Space!</div>
                                </div>

                                <div class="tp-caption sft sfb tp-resizeme" data-x="center" data-hoffset="0" data-y="center" data-voffset="-20" data-speed="1500" data-start="500" data-easing="easeOutExpo" data-splitin="none" data-splitout="none" data-elementdelay="0.01" data-endelementdelay="0.3" data-endspeed="1200" data-endeasing="Power4.easeIn">
                                    <h2 class="medium-title">Coworking Space for Professionals</h2>
                                </div>

                                <div class="tp-caption sft sfb tp-resizeme" data-x="center" data-hoffset="0" data-y="center" data-voffset="30" data-speed="1500" data-start="1000" data-easing="easeOutExpo" data-splitin="none" data-splitout="none" data-elementdelay="0.01" data-endelementdelay="0.3" data-endspeed="1200" data-endeasing="Power4.easeIn">
                                    <div class="sub-title white-text">Fully Furnished, Superfast Internet, Meeting Rooms, Lockers</div>
                                </div>

                                <div class="tp-caption sfb sfb tp-resizeme" data-x="center" data-hoffset="0" data-y="center" data-voffset="90" data-speed="1500" data-start="1500" data-easing="easeOutExpo" data-splitin="none" data-splitout="none" data-elementdelay="0.01" data-endelementdelay="0.3" data-endspeed="1200" data-endeasing="Power4.easeIn"><a href="#" class="theme-btn btn-style-one">Book a Seat Now</a> &ensp; <a href="#" class="theme-btn btn-style-two">View Pricing</a></div>

                            </li>

                             <li data-transition="fade" data-slotamount="1" data-masterspeed="1000" data-thumb="assets/images/slider/slider_03.jpg" data-saveperformance="off" data-title="Awesome Title Here">
                                <img src="assets/images/slider/slider_03.jpg" alt="" data-bgposition="center top" data-bgfit="cover" data-bgrepeat="no-repeat">
                                <div class="overlay-layer"></div>
                                <div class="tp-caption sft sfb tp-resizeme" data-x="center" data-hoffset="0" data-y="center" data-voffset="-70" data-speed="1500" data-start="0" data-easing="easeOutExpo" data-splitin="none" data-splitout="none" data-elementdelay="0.01" data-endelementdelay="0.3" data-endspeed="1200" data-endeasing="Power4.easeIn">
                                    <div class="sub-title alterternate">Welcome to Business Space!</div>
                                </div>

                                <div class="tp-caption sft sfb tp-resizeme" data-x="center" data-hoffset="0" data-y="center" data-voffset="-20" data-speed="1500" data-start="500" data-easing="easeOutExpo" data-splitin="none" data-splitout="none" data-elementdelay="0.01" data-endelementdelay="0.3" data-endspeed="1200" data-endeasing="Power4.easeIn">
                                    <h2 class="medium-title">Coworking Space for Professionals</h2>
                                </div>

                                <div class="tp-caption sft sfb tp-resizeme" data-x="center" data-hoffset="0" data-y="center" data-voffset="30" data-speed="1500" data-start="1000" data-easing="easeOutExpo" data-splitin="none" data-splitout="none" data-elementdelay="0.01" data-endelementdelay="0.3" data-endspeed="1200" data-endeasing="Power4.easeIn">
                                    <div class="sub-title white-text">Fully Furnished, Superfast Internet, Meeting Rooms, Lockers</div>
                                </div>

                                <div class="tp-caption sfb sfb tp-resizeme" data-x="center" data-hoffset="0" data-y="center" data-voffset="90" data-speed="1500" data-start="1500" data-easing="easeOutExpo" data-splitin="none" data-splitout="none" data-elementdelay="0.01" data-endelementdelay="0.3" data-endspeed="1200" data-endeasing="Power4.easeIn"><a href="contact.html" class="theme-btn btn-style-one">Book a Seat Now</a> &ensp; <a href="contact.html" class="theme-btn btn-style-two">View Pricing</a></div>

                            </li>
                            
                        </ul>
                        </div>
                    </div>
                </div>
        </section>
        <!-- ######## Slider End ####### -->
        
        
        <!--  ************************* Ammenties Starts Here ************************** -->
        <section>
            <div class="ammenties">
                <div class="container">
                    <div class="row sec-title">
                        <h2>AMENITIES</h2>
                    </div>
                    <div class="row">
                        <div class="col-sm-4">
                            <div class="ament-item">
                           <i class="fas fa-map-marker-alt"></i><br>
                            <b>Prime Location</b></div>
                        </div>
                        <div class="col-sm-4">
                            <div class="ament-item">
                           <i class="fas fa-wifi"></i><br>
                            <b>Secure Internet</b></div>
                        </div>
                        <div class="col-sm-4">
                            <div class="ament-item">
                            <i class="fas fa-users"></i><br>
                            <b>Meeting  Room</b></div>
                        </div>
                        <div class="col-sm-4">
                            <div class="ament-item">
                            <i class="fas fa-suitcase"></i><br>
                            <b>Short Term Office</b></div>
                        </div>
                        <div class="col-sm-4">
                            <div class="ament-item">
                           <i class="fas fa-cloud"></i><br>
                            <b>Virtual Office</b></div>
                        </div>
                        <div class="col-sm-4">
                            <div class="ament-item">
                           <i class="fas fa-desktop"></i><br>
                            <b>Private Office Space & Cabin</b></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- ######## Ammenties End ####### -->
        
        
        
        <!--  ************************* Aboutus Starts Here ************************** -->
        
           <section id="about-us" class="row home-about">
            <div class="col-sm-6 about-img">
                <img src="assets/images/about_home.jpg" alt="About Home">
            </div>
            <div class="col-sm-6 adout-det">
                <div class="layy">
                    <b>About Business Space</b>
                    <p>Business Space by Lifeart is located in one of Thiruvananthapuram’s most easily accessible and capital hubs of important offices & business establishments. This location is right 450 mts to the Official residence of the Governor of Kerala and hardly in the tri-junction centre of Kowdiar Palace, Kerala State Police Headquarters & Kanakakkunnu Palace, making your commute a breeze. Also situated right off the heart of the Capital City of Kerala, this building is a short drive from Thiruvananthapuram International Airport. Spread over 1300sqft, Business Space by Lifeart features a simple lounge, a beautiful corporate workspace that can help your business grow.  </p>
                    
                    <p>Our spaces are designed to promote productivity whether you're a team of one or 10, and month-to-month flexibility means your space is just as lively as you are. If you're looking for a well-connected and affordable office space, choose Business Space by Lifeart.</p>
                   
                </div>
            </div>
        </section>
            
        
         <!-- ######## Aboutus End ####### -->
         
         
          <!--  ************************* Meeting Room Starts Here ************************** -->
              
              <section id="meeting-room" class="meeting-room row">
                  <div class="container">
                       <div class="row sec-title">
                        <h2>Our Gallery</h2>
                    </div>
                      
                      <div class="container">
              <div class="row">
                

        <div class="gallery-filter">
            <button class="btn btn-default filter-button" data-filter="all">All</button>
            <button class="btn btn-default filter-button" data-filter="hdpe">Front Office</button>
            <button class="btn btn-default filter-button" data-filter="sprinkle">Conference Hall</button>
            <button class="btn btn-default filter-button" data-filter="spray"> Office Desk</button>
           
        </div>
        <br/>



            <div class="gallery_product col-lg-4 col-md-4 col-sm-4 col-xs-6 filter hdpe">
                <img src="assets/images/gallery/gallery_01.jpg" class="img-responsive">
            </div>

            <div class="gallery_product col-lg-4 col-md-4 col-sm-4 col-xs-6 filter sprinkle">
                <img src="assets/images/gallery/gallery_02.jpg" class="img-responsive">
            </div>

            <div class="gallery_product col-lg-4 col-md-4 col-sm-4 col-xs-6 filter hdpe">
                <img src="assets/images/gallery/gallery_03.jpg" class="img-responsive">
            </div>

            <div class="gallery_product col-lg-4 col-md-4 col-sm-4 col-xs-6 filter irrigation">
                <img src="assets/images/gallery/gallery_04.jpg" class="img-responsive">
            </div>

            <div class="gallery_product col-lg-4 col-md-4 col-sm-4 col-xs-6 filter spray">
                <img src="assets/images/gallery/gallery_05.jpg" class="img-responsive">
            </div>

          

            <div class="gallery_product col-lg-4 col-md-4 col-sm-4 col-xs-6 filter spray">
                <img src="assets/images/gallery/gallery_06.jpg" class="img-responsive">
            </div>

            

           
        </div>
    </div>
                  </div>
              </section>
          
           <!-- ######## Meeting Room End ####### -->
           
           
            <!--  ************************* Co-Working Space Starts Here ************************** -->
            
            <section class="co-workin-space">
                <div class="inlay row">
                    <div class="container">
                       <div class="row">
                           <div class="col-sm-6">
                                <div class="row sec-title">
                                    <h2>Co-Working Space </h2>
                                </div>
                                <div class="row">
                                    <p>For the uninitiated, coworking is an open, communicative and no-barrier office culture where you share workspace with several individuals and in effect, several organizations. This concept is more evolved in the West. India, however, is getting familiar and slowly marching towards these shared spaces. </p>
                                </div>
                           </div>
                           <div class="col-sm-6">
                                <div class="row sec-title">
                                    <h2>Why Business Space  </h2>
                                </div>
                                <div class="row">
                                    <p>Business Space by Lifeart features a simple lounge, a beautiful corporate workspace that can help your business grow in the heart of the capital city of Thiruvananthapuram for anyone who looks for a well-connected and affordable office space </p>
                                </div>
                           </div>
                       </div>
                       
                    </div>
                </div>
            </section>
            
            <!-- ######## Meeting Room End ####### -->      
            
           
            <!--  ************************* Pricing Starts Here ************************** -->
                
                <section id="pricing" class="row pricing">
                    <div class="container">
                        <div class="row sec-title">
                            <h2>OUR PRICING</h2>
                        </div>
                        <div class="row">
                            <div class="col-sm-4">
                                <div class="price-tab">
                                    <img src="assets/images/price/price_01.jpg" alt="price-1"><br>
                                    <b>Office Desk</b>
                                    <p>Starting at Rs.2500 / Month</p>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="price-tab">
                                    <img src="assets/images/price/price_02.jpg" alt="price-2"><br>
                                    <b>Conference Room</b>
                                    <p>Starting at Rs.900 / 3 Hrs</p>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="price-tab">
                                    <img src="assets/images/price/price_03.jpg" alt="price-3"><br>
                                    <b>Flexi Desk</b>
                                    <p>Per day Rs 300</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            
            <!-- ######## Pricing End ####### -->
            
            
             <!--  ************************* Location Starts Here ************************** -->
             
             <div id="location" class="section location row">
                 <div class="col-sm-4 no-padding map">
                     <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d28708065.234234795!2d-66.01675464586651!3d58.515900487952095!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1sen!2sin!4v1529505418130"  height="350" frameborder="0" style="border:0" allowfullscreen></iframe>
                 </div>
                 <div class="col-sm-8 det">
                     <div class="row sec-title">
                            <h2>VELLAYAMBALAM</h2>
                    </div>
                    <div class="row">
                        <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including  </p>
                    </div>
                 </div>
             </div>
            
             <!-- ######## Location End ####### -->
             
             
              <!--  ************************* Contact Us Starts Here ************************** -->
              
              <section id="contact-us" class="contact-us row">
                  <div class="container">
                      <div class="row sec-title">
                            <h2>CONTACT US</h2>
                            <p>Let's discuss how we can help you get started <br>
                            You can reach us at
                            </p>
                       </div>
                      <div class="row">
                          <div class="col-sm-4">
                              <div class="contat-det">
                                 <i class="fas fa-map-marker-alt"></i>
                                  <br>
                                  <p>2nd Floor, Ashock Chambers,<br>  Roos Street, California</p>
                              </div>
                          </div>
                          <div class="col-sm-4">
                              <div class="contat-det">
                                 <i class="fas fa-phone"></i>
                                  <br>
                                  <p> 0564 6786 <br>
                                      +91 78556 42158, 
                                      +91 86754 255552 <br>
                                  </p>
                              </div>
                          </div>
                          <div class="col-sm-4">
                              <div class="contat-det">
                                 <i class="fas fa-envelope"></i>
                                  <br>
                                  <p>helpworkingspace@gmail.com</p>
                              </div>
                          </div>
                      </div>
                  </div>
              </section>
              
               <!-- ######## Contact Us End ####### -->
               
               
            <!--  ************************* Copyright Starts Here ************************** -->
        <div class="copy row">
            <div class="container">
                <div class="row">
                    <div class="col-sm-8">
                        <p>Copyright © 2018 Lifeart Group Design & Developed by SmartEye Technologies</p>

                    </div>
                    <div class="col-sm-4">
                        <ul class="foot-social">
                            <li><i class="fab fa-facebook-f"></i></li>
                            <li><i class="fab fa-twitter"></i></li>
                            <li><i class="fab fa-pinterest-p"></i></li>
                            <li><i class="fab fa-google-plus-g"></i></li>
                        </ul>
                    </div>
                </div>

            </div>
        </div>

        <!-- ######## Copyright End ####### -->   
        
        </div>
        <!-- jQuery first, then Popper.js, then Bootstrap JS -->
        <script src="assets/js/jquery-3.2.1.min.js"></script>
        <script src="assets/js/popper.js"></script>
        <script src="assets/js/bootstrap.min.js"></script>
        <script src="assets/plugins/revolution/js/revolution.min.js"></script>
        <script src="assets/plugins/scroll-nav/js/jquery.easing.min.js"></script>
        <script src="assets/plugins/scroll-nav/js/scrolling-nav.js"></script>
        <script src="assets/js/script.js"></script>
</body>

</html>