
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Restraunt</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css"
        integrity="sha512-iBBXm8fW90+nuLcSKlbmrPcLa0OT92xO1BIsZ+ywDWZCvqsWgccV3gFoRBv0z+8dLJgyAHIhR35VZc2oM/gI1w=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
        <link rel="stylesheet" href="home.css">
</head>

<body>
    <nav class="navbar">
        <div class="navbar-container container">
            <input type="checkbox" name="Check">
            <div class="hamburger-lines">
                <span class="line line1"></span>
                <span class="line line2"></span>
                <span class="line line3"></span>
            </div>
            <ul class="menu-items">
                <li><a href="login.php">Login</a></li>
                <li><a href="#home">Home</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="#food">Category</a></li>
                <li><a href="menu.html">Menu</a></li>
                <li><a href="php-invoice/php-invoice/login.php">Bill</a></li>
                <li><a href="#testimonials">Reviews</a></li>
                <li><a href="#contact">Contact</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
            <h1 class="logo">TANUSHRI</h1>
            <hr>
        </div>
    </nav>
    <section class="showcase-area" id="showcase">
        <div class="showcase-container">
            <h1 class="main-title" id="home">First, we eat. Then, we do everything else.</h1>
            <p>Good food is good mood.</p>
            <a href="#food-menu" class="btn btn-primary">Menu</a>
        </div>
    </section>

    <section id="about">
        <div class="about-wrapper container">
            <div class="about-text">
                <p class="small">About Us</p>
                <h2>Food is like a language, it communicates so much.</h2>
                <p>
                    Welcome to TANUSHRI Restaurant

Nestled in the heart of Pune, TANUSHRI is the culmination of a lifelong dream and a shared passion for exceptional dining. Established in 2024 , our journey began with a simple desire—to create a haven where flavors dance, and every meal is a celebration.
The Culinary Tapestry
At TANUSHRI , we view food as an art form. Our culinary artisans, under the guidance of Executive Chef Ranveer Brar , embark on a daily quest for perfection. Each dish is a canvas, and every ingredient is a stroke of inspiration, resulting in a menu that tells a story of creativity and innovation.
<br>
Tanjila Tamboli ,
Shriya Mishra..
Founder & Head Chef, TANUSHRI
 </p>
            </div>
            <div class="about-img">
                <img src="images/kitchen.webp" alt="food" />
            </div>
        </div>
    </section>
    <section id="food">
        <h2>Types of food</h2>
        <div class="food-container container">
            <div class="food-type fruite">
                <div class="img-container">
                    <img src="images/type of food 3.jpg" alt="error" />
                    <div class="img-content">
                        <h3>Meal & Salad</h3>
                        <a href="https://en.wikipedia.org/wiki/List_of_chicken_dishes" class="btn btn-primary" target="blank">learn
                            more</a>
                    </div>
                </div>
            </div>
            <div class="food-type vegetable">
                <div class="img-container">
                    <img src="images/type of food 1.jpg" alt="error" />
                    <div class="img-content">
                        <h3>vegetables & grains</h3>
                        <a href="https://en.wikipedia.org/wiki/Vegetable" class="btn btn-primary" target="blank">learn
                            more</a>
                    </div>
                </div>
            </div>
            <div class="food-type grin">
                <div class="img-container">
                    <img src="images/type of food 2.webp" alt="error" />
                    <div class="img-content">
                        <h3>Fast Food</h3>
                        <a href="https://en.wikipedia.org/wiki/List_of_street_foods" class="btn btn-primary" target="blank">learn
                            more</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section id="food-menu">
        <h2 class="food-menu-heading">Food Menu</h2>
        <div class="food-menu-container container">
            <div class="food-menu-item">
                <div class="food-img">
                    <img src="images/misal-pav-5.jpg" alt="error" />
                </div>
                <div class="food-description">
                    <h2 class="food-titile">Misal-Pav</h2>
                    <p>
                        Misal pav (Marathi: मिसळपाव) is a dish from the Indian state of Maharashtra. It consists of misal (a spicy curry usually made from moth beans) and pav (a type of Indian bread roll). The final dish is topped with farsan or sev, onions, lemon and coriander
                    </p>
                    <p class="food-price">Price: &#8377; 60</p>
                </div>
            </div>

            <div class="food-menu-item">
                <div class="food-img">
                    <img src="images/chicken curry.jpeg" alt="error" />
                </div>
                <div class="food-description">
                    <h2 class="food-titile">Chicken Curry</h2>
                    <p>
                        Chicken curry from the Indian subcontinent typically features chicken stewed in a tomato-based sauce seasoned with aromatic spices.
                    </p>
                    <p class="food-price">Price: &#8377; 190</p>
                </div>
            </div>
            <div class="food-menu-item">
                <div class="food-img">
                    <img src="images/matar paneer.jpeg"/>
                </div>
                <div class="food-description">
                    <h2 class="food-titile">Matar-Paneer</h2>
                    <p>
                        Matar paneer recipe is a popular Indian Curry dish made with green peas and Paneer (Indian cottage cheese) in a base of onions, tomatoes, cashews, spices and herbs.
                    </p>
                    <p class="food-price">Price: &#8377; 150</p>
                </div>
            </div>
            <div class="food-menu-item">
                <div class="food-img">
                    <img src="images/Punjabi-Aloo-Matar-Recipe.jpg" alt="error" />
                </div>
                <div class="food-description">
                    <h2 class="food-titile">Aloo-Matar</h2>
                    <p>
                        Aloo Matar is a classic Indian curry made with potatoes and green peas. Using basic Indian spices like cumin, coriander, turmeric, this was a staple that I grew up eating. It’s vegan and best enjoyed with rotis or hot puris and is easy enough to make for a weeknight meal!
                    </p>
                    <p class="food-price">Price: &#8377; 120</p>
                </div>
            </div>
            <div class="food-menu-item">
                <div class="food-img">
                    <img src="images/Tandoori-roti.png" alt="" />
                </div>
                <div class="food-description">
                    <h2 class="food-titile">Tandoori-Roti</h2>
                    <p>
                        Make restaurant style Tandoori Roti at home without any tandoor with this easy step by step recipe. These rotis are crisp on the edges and soft in the center and make the perfect pairing with creamy dals and curries..
                    </p>
                    <p class="food-price">Price: &#8377; 20</p>
                </div>
            </div>
            <div class="food-menu-item">
                <div class="food-img">
                    <img src="images/wadapav.webp" alt="" />
                </div>
                <div class="food-description">
                    <h2 class="food-titile">Vada pav</h2>
                    <p>
                        Vada pav is a vegetarian fast food dish native to the state of Maharashtra. The dish consists of a deep fried potato dumpling placed inside a bread bun (pav) sliced almost in half through the middle. It is generally accompanied with one or more chutneys and a green chilli pepper.
                    </p>
                    <p class="food-price">Price: &#8377; 20</p>
                </div>
            </div>
            <div class="food-menu-item">
                <div class="food-img">
                    <img src="images/Noodles.jpg" alt="" />
                </div>
                <div class="food-description">
                    <h2 class="food-titile">Noodles</h2>
                    <p>
                        Chinese noodles are generally made from either wheat flour, rice flour, or mung bean starch, with wheat noodles being more commonly produced and consumed with the ancient wooden noodles mold technology in northern China and rice noodles being more typical of southern China.
                    </p>
                    <p class="food-price">Price: &#8377; 80</p>
                </div>
            </div>
            <div class="food-menu-item">
                <div class="food-img">
                    <img src="images/fried-rice-2.jpg" alt="" />
                </div>
                <div class="food-description">
                    <h2 class="food-titile">Fried-Rice</h2>
                    <p>
                        The basic elements of Chinese fried rice include rice, meat and vegetables, soy sauce and garlic. A number of fried rice recipes have been developed in China, such as Yangzhou and Sichuan fried rice.
                    </p>
                    <p class="food-price">Price: &#8377; 90</p>
                </div>
            </div>
        </div>
    </section>
    <section id="testimonials">
        <h2 class="testimonial-title">What Our Customers Say</h2>
        <div class="testimonial-container container">
            <div class="testimonial-box">
                <div class="customer-detail">
                    <div class="customer-photo">
                        <img src="images/tuba.jpg" alt="" />
                        <p class="customer-name">Tuba</p>
                    </div>
                </div>
                <div class="star-rating">
                    <span class="fa fa-star checked"></span>
                    <span class="fa fa-star checked"></span>
                    <span class="fa fa-star checked"></span>
                    <span class="fa fa-star checked"></span>
                    <span class="fa fa-star checked"></span>
                </div>
                <p class="testimonial-text">
                    I was so impressed with my breakfast this morning! I tried the Fried Green Tomato Benedict and my boyfriend got the Crab Cakes Benedict. We both finished our whole plates and were so impressed with the quality of the food and the short amount of time it took to receive it. Our waitress was sweet and helpful. I will definitely be back!
                </p>

            </div>
            <div class="testimonial-box">
                <div class="customer-detail">
                    <div class="customer-photo">
                        <img src="https://i.postimg.cc/sxd2xCD2/female-photo1.jpg" alt="" />
                        <p class="customer-name">Shakirah</p>
                    </div>
                </div>
                <div class="star-rating">
                    <span class="fa fa-star checked"></span>
                    <span class="fa fa-star checked"></span>
                    <span class="fa fa-star checked"></span>
                    <span class="fa fa-star checked"></span>
                    <span class="fa fa-star checked"></span>
                </div>
                <p class="testimonial-text">
                    Breakfast was delicious. Like a good homestyle country savory breakfast (and Im from the south, thats saying a lot)… Enjoyed the whole experience and definitely recommend this place for a place to eat on the cape.
                </p>

            </div>
            <div class="testimonial-box">
                <div class="customer-detail">
                    <div class="customer-photo">
                        <img src="images/Nashra.jpg" alt="" />
                        <p class="customer-name">Nashra</p>
                    </div>
                </div>
                <div class="star-rating">
                    <span class="fa fa-star checked"></span>
                    <span class="fa fa-star checked"></span>
                    <span class="fa fa-star checked"></span>
                    <span class="fa fa-star checked"></span>
                    <span class="fa fa-star checked"></span>
                </div>
                <p class="testimonial-text">
                    I go to breakfast or lunch weekly with a group of older women. In addition to the really good food, I must say that our waitress today was so kind and patient, as the group tried to decide what they wanted and were talking non-stop. 🤪 My husband and I love dinner there as well. We are so fortunate to have this outstanding restaurant in our town of Eastham
                </p>

            </div>
        </div>
    </section>
    <section id="contact">
        <div class="contact-container container">
            <div class="contact-img">
                <img src="images/contact.webp" alt="" />
            </div>

            <div class="form-container">
                <h2>Contact Us</h2>
                <input type="text" placeholder="Your Name" name="Your Name"/>
                <input type="email" placeholder="E-Mail" name="mail"/>
                <textarea cols="30" rows="6" placeholder="Type Your Message"></textarea>
                <a href="#" class="btn btn-primary">Submit</a>
            </div>
        </div>
    </section>
    <footer id="footer">
        <h2>Shop No 23 , Roghey Bulding , Gate No 1 , Azam Campus , Camp Pune-1</h2>
    </footer>
    <!-- .................../ JS Code for smooth scrolling /...................... -->

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
    <script src="app.js"></script>
</html>

</body>

</html>