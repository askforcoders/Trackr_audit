<!DOCTYPE html>
<?php
ob_start();
include '../includes/check.php';
?>
<?php include '../includes/functions.php'; ?>
<?php include '../includes/header.php'; ?>
<?php include '../includes/navbar.php'; ?>

<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1,shrink-to-fit=no" />
    <title>V-Mart FAQ</title>
    <style>
        body {
            background-color: #f8f9fa;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        
        }



        .category-btn.category-active {
            background-color: #91171f !important;
            border-color: #91171f !important;
            color: #fff !important;
        }


        .category-btn.category-active:hover {
            background-color: #7d1219 !important;
            border-color: #7d1219 !important;
            color: #fff !important;
        }

        .category-btn {
            background-color: transparent;
            color: #91171f;
            border: 1px solid #91171f;
            border-radius: 5px;
            font-weight: 600;
            margin: 3px;
            padding: 5px 15px;
        }

        .faq-container {
            max-width: 980px;
            margin: auto;
            text-align: center;
        }


        .faq-question {
            color: #000;
            /* default color */
            font-weight: bold;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        /* When expanded (clicked): Bootstrap removes 'collapsed' class */
        .faq-question:not(.collapsed) {
            color: #91171f;
        }

        /* Optional: Color on hover */
        .faq-question:hover {
            text-decoration: none;
            color: #91171f;
        }

        .card {
            border-radius: .5rem;
        }

        .card-header a {
            display: block;
            color: #343a40;
            text-decoration: none;
            font-size: 18px;
            font-weight: 600;
        }

        .card-header a:hover {
            text-decoration: none;
            color: #91171f;
        }

        /* .page-title {
            margin-top: 24px;
            margin-bottom: 18px;
            color: #dc3545;
            font-weight: 600;
            text-align: center;
        } */

        .section-note-header {
            text-align: center;
            font-size: 20px;
            color: #202020ff;
            font-weight: 700;
            margin-bottom: 18px;
        }

        ul {
            margin-bottom: 0;
            padding-left: 20px;
        }

        .btn-primary.category-active {
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
        }















         .regB {
        position: relative;
        background: linear-gradient(135deg, rgba(230, 175, 46, 0.2), rgba(61, 52, 139, 0.2), rgba(230, 175, 46, 0.2));
        border-radius: 10px;
        padding: 20px;
        border: 1px solid transparent;
        transition: all 0.5s ease;
        /* overflow: hidden;  */
    }

      /* Overlay Layer */
    .regB::after {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(45deg, rgba(230, 175, 46, 0.2), rgba(61, 52, 139, 0.2), rgba(255,255,0,0.2));
        opacity: 0;
        transition: opacity 0.5s ease;
        pointer-events: none; /* Allows clicks to pass through */
    }

    .regB:hover::after {
        opacity: 0.5;
    }
/* 
    .regB:hover img {
        transform: scale(1.1);
    } */


     .login-container {
      width: 100%;
      max-width: 800px;
      /* padding: 45px; */
      background: #380A13;
      box-shadow: 0 0 10px rgb(24, 24, 24);
      /* border-radius: 8px; */
    }
  /* .login-container {
      border-radius: 30px;
    } */


      /* .mylogo {
    height: 100px !important; 
    width: auto;              
 } */ 
.mylogo {
    height: 90px;         /* adjust as needed */
    width: auto;
    display: block;
}

.pageHeading {
    line-height: 1;       /* prevent extra vertical space */
}







.faq-card {
  opacity: 1;
  transform: translateY(0);
  transition: opacity .22s ease, transform .22s ease;
  will-change: opacity, transform;
}
.faq-card.is-hidden {
  opacity: 0;
  transform: translateY(6px);
  pointer-events: none;
  height: 0;         /* optional if your layout allows */
  margin: 0;         /* optional */
  overflow: hidden;  /* optional */
}


.headMain{
     margin-left: 100px; /* space between logo and heading */
}


.card-body{
text-align: left;
}


/* ////////////////////////////////////////////////ANIMATION ////////////////////////////////////////////////////// */

    </style>
</head>
<!-- style="margin-bottom:100px;" -->
<body class="regB">
    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4" >
        <div >
      
<div class="d-flex align-items-center pt-3 pb-2 mb-3 border-bottom container headMain">
    <div class="logo_container mr-2">
        <img src="../../img/fox.svg" alt="Logo" class="mylogo">
    </div>
    <h1 class="pageHeading h2 mb-0">FAQs</h1>
</div>


        <div class="container py-4">
            <div class="section-note-header">A SHORT INTRODUCTION OF VMART RETAIL LTD</div>
            <!-- Category Buttons (centered) -->
            <div class="form-group row">
                <div class="col-md-1"></div>
                <div class="col-md-10">
                    <div class="text-center mb-4">
                        <button class="btn  category-btn category-active" data-category="all">All</button>
                        <button class="btn  category-btn" data-category="intro">Introduction</button>
                        <button class="btn  category-btn" data-category="products">Products &
                            Services</button>
                        <button class="btn  category-btn" data-category="performance">Performance &
                            Growth</button>
                        <button class="btn  category-btn" data-category="organization">Organizational
                            Structure</button>
                        <button class="btn  category-btn" data-category="employee">Employee Benefits &
                            Culture</button>
                        <button class="btn  category-btn" data-category="work">Work Environment &
                            Policies</button>
                        <button class="btn  category-btn" data-category="technology">Technology &
                            Systems</button>
                        <button class="btn  category-btn" data-category="ethics">Ethics & Compliance</button>
                        <button class="btn  category-btn" data-category="contact">Contact
                            Information</button>
                        <button class="btn  category-btn" data-category="core">Core Value of VMart</button>
                    </div>
                </div>
            </div>

            <!-- FAQ area -->
            <div class="faq-container">
                <div class="card mb-2 faq-card" data-category="intro">
                    <div class="card-header" id="h1">
                        <a data-toggle="collapse" href="#c1" aria-expanded="false" class="collapsed faq-question"
                            aria-controls="c1"> What is
                            V-Mart's vision and mission?</a>
<!-- 
                        <a class="collapsed faq-question" data-toggle="collapse" href="#c1" aria-expanded="false"
                            aria-controls="c1">
                            What is V-Mart's vision and mission?
                        </a> -->
                    </div>
                    <div id="c1" class="collapse">
                        <div class="card-body">
                            <strong>Vision:</strong> Be the #No-1 Value Fashion Omni Retailer of Bharat<br><br>
                            <strong>Mission:</strong> To serve the youth & young Indian families in Tier 2/3 cities by
                            providing them with the best possible value, as well as the widest possible range in a
                            convenient environment supported by a digital shopping experience.
                        </div>
                    </div>
                </div>

                <!-- Q2 -->
                <div class="card mb-2 faq-card" data-category="intro">
                    <div class="card-header " id="h2">
                        <a data-toggle="collapse" href="#c2" aria-expanded="false" class="collapsed faq-question"
                            aria-controls="c2"> How many
                            stores does V-Mart operate and where?</a>
                    </div>
                    <div id="c2" class="collapse">
                        <div class="card-body">
                            V-Mart operates more than <strong>500 stores</strong> across <strong>27 states and
                                UTs</strong> in India. The company is present in approximately 300 cities, focusing
                            primarily on Tier II, III, and IV markets. These stores are mainly operated under the Name
                            of <strong>VMART, UNLIMITED & LIMEROAD</strong>.
                        </div>
                    </div>
                </div>

                <!-- Q3 -->
                <div class="card mb-2 faq-card" data-category="intro">
                    <div class="card-header" id="h3">
                        <a data-toggle="collapse" href="#c3" aria-expanded="false" class="collapsed faq-question"
                            aria-controls="c3"> What are the
                            key milestones in V-Mart's journey?</a>
                    </div>
                    <div id="c3" class="collapse">
                        <div class="card-body">
                            <ul>
                                <li><strong>2002:</strong> Incorporated as Varin Commercial Private Limited</li>
                                <li><strong>2003:</strong> Opened first store in Gujarat</li>
                                <li><strong>2013:</strong> Public issue and PE investment</li>
                                <li><strong>2017:</strong> Crossed INR 1000 Cr total revenue milestone</li>
                                <li><strong>2021:</strong> Acquired Arvind's Lifestyle Unlimited retail business</li>
                                <li><strong>2022:</strong> Acquired Limeroad</li>
                                <li><strong>2024:</strong> Reached 500 stores milestone</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- PRODUCTS & SERVICES: Q4,Q5,Q6 -->
                <div class="card mb-2 faq-card" data-category="products">
                    <div class="card-header" id="h4">
                        <a data-toggle="collapse" href="#c4" aria-expanded="false" class="collapsed faq-question"
                            aria-controls="c4"> What products
                            does V-Mart sell?</a>
                    </div>
                    <div id="c4" class="collapse">
                        <div class="card-body">
                            V-Mart offers three main categories:<br>
                            <ul>
                                <li><strong>Apparel (93.60% of sales mix):</strong> Men's, women's, and children's
                                    clothing including top wear, bottom wear, innerwear</li>
                                <li><strong>Non-Apparel (3.80%):</strong> Footwear, bags, toys, home products, beauty
                                    products</li>
                                <li><strong>Kirana (1.20%):</strong> Food, Non Food & Staples</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="card mb-2 faq-card" data-category="products">
                    <div class="card-header" id="h5">
                        <a data-toggle="collapse" href="#c5" aria-expanded="false" class="collapsed faq-question"
                            aria-controls="c5"> What are
                            V-Mart's private label brands?</a>
                    </div>
                    <div id="c5" class="collapse">
                        <div class="card-body">
                            Key private label brands include <strong>Fellows, J White, Kidistan, and Rosserra.</strong>
                        </div>
                    </div>
                </div>

                <div class="card mb-2 faq-card" data-category="products">
                    <div class="card-header" id="h6">
                        <a data-toggle="collapse" href="#c6" aria-expanded="false" class="collapsed faq-question"
                            aria-controls="c6"> Does V-Mart
                            have an online presence?</a>
                    </div>
                    <div id="c6" class="collapse">
                        <div class="card-body">
                            Yes, V-Mart has multiple digital channels:
                            <ul>
                                <li><strong>V-Mart website:</strong> <a href="https://www.vmart.co.in" target="_blank"
                                        rel="noopener">www.vmart.co.in</a></li>
                                <li><strong>Limeroad app and website:</strong> <a href="https://www.limeroad.com"
                                        target="_blank" rel="noopener">www.limeroad.com</a></li>
                                <li>Over 3 million app downloads</li>
                                <li>Digital sales mix is approximately 3%</li>
                                <li>Processing 2 lakh+ orders monthly</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- PERFORMANCE & GROWTH: Q7,Q8 -->
                <div class="card mb-2 faq-card" data-category="performance">
                    <div class="card-header" id="h7">
                        <a data-toggle="collapse" href="#c7" aria-expanded="false" class="collapsed faq-question"
                            aria-controls="c7"> What were the
                            key highlights for Q4 FY25?</a>
                    </div>
                    <div id="c7" class="collapse">
                        <div class="card-body">
                            <ul>
                                <li>Revenue Growth: 17% YoY</li>
                                <li>Same Store Sales Growth: 8%</li>
                                <li>EBITDA Growth: 70% YoY (8.7% of Revenue)</li>
                                <li>PAT Growth: 148% YoY (2.4% of revenue)</li>
                                <li>Stores Opened: 13 (net addition after closures: 9)</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="card mb-2 faq-card" data-category="performance">
                    <div class="card-header" id="h8">
                        <a data-toggle="collapse" href="#c8" aria-expanded="false" class="collapsed faq-question"
                            aria-controls="c8"> What is the
                            market opportunity for V-Mart?</a>
                    </div>
                    <div id="c8" class="collapse">
                        <div class="card-body">
                            <ul>
                                <li>Only 1/3rd+ districts in India have organized retail</li>
                                <li>600+ districts with over 4000 towns in India</li>
                                <li>In locations where V-Mart is present, they service approximately 5-6% of the market
                                </li>
                                <li>Each district has potential for multiple stores</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- ORGANIZATIONAL STRUCTURE: Q9,Q10 -->
                <div class="card mb-2 faq-card" data-category="organization">
                    <div class="card-header" id="h9">
                        <a data-toggle="collapse" href="#c9" aria-expanded="false" class="collapsed faq-question"
                            aria-controls="c9"> Who are the
                            key leaders at V-Mart?</a>
                    </div>
                    <div id="c9" class="collapse">
                        <div class="card-body">
                            <ul>
                                <li><strong>Chairman & Independent Director:</strong> Akash Mundra</li>
                                <li><strong>Managing Director:</strong> Lalit Agarwal</li>
                                <li><strong>CFO:</strong> Anand Agarwal</li>
                                <li><strong>COO:</strong> Vineet Jain</li>
                                <li><strong>Chief Digital Officer:</strong> Jaideep Jaiman</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="card mb-2 faq-card" data-category="organization">
                    <div class="card-header" id="h10">
                        <a data-toggle="collapse" href="#c10" aria-expanded="false" class="collapsed faq-question"
                            aria-controls="c10"> How is
                            V-Mart organized operationally?</a>
                    </div>
                    <div id="c10" class="collapse">
                        <div class="card-body">
                            The company operates through:
                            <ul>
                                <li><strong>5 Zones:</strong> UP, Bihar, North, East, and South</li>
                                <li><strong>Head Office:</strong> Located in Gurugram</li>
                                <li><strong>Warehouses:</strong> Palwal (Haryana) and Bangalore</li>
                                <li><strong>Palwal New Warehouse:</strong> 5 lakh sq ft facility added in 2023</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- EMPLOYEE BENEFITS & CULTURE: Q11-Q15 -->
                <div class="card mb-2 faq-card" data-category="employee">
                    <div class="card-header" id="h11">
                        <a data-toggle="collapse" href="#c11" aria-expanded="false" class="collapsed faq-question"
                            aria-controls="c11"> What
                            employee discount do I get?</a>
                    </div>
                    <div id="c11" class="collapse">
                        <div class="card-body">
                            Employee discounts vary by level:
                            <ul>
                                <li><strong>Store level (except SM/ASM/MT):</strong> Rs. 25,000 annual purchase limit
                                </li>
                                <li><strong>SM/ASM/Management Trainee:</strong> Rs. 35,000 annual purchase limit</li>
                                <li><strong>HO/WH/Zonal Office:</strong> Rs. 50,000 annual purchase limit</li>
                                <li><strong>Employee Discount Rate:</strong> 20%</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="card mb-2 faq-card" data-category="employee">
                    <div class="card-header" id="h12">
                        <a data-toggle="collapse" href="#c12" aria-expanded="false" class="collapsed faq-question"
                            aria-controls="c12"> What
                            healthcare benefits are provided?</a>
                    </div>
                    <div id="c12" class="collapse">
                        <div class="card-body">
                            <strong>V-Care Program</strong> includes:
                            <ul>
                                <li><strong>Connect & Heal (CNH):</strong> Tele-consultation for employee + 5 dependants
                                </li>
                                <li><strong>15,000+ doctor network</strong> across 500+ cities</li>
                                <li><strong>Up to 30% discount</strong> on diagnostic tests at NABL accredited labs</li>
                                <li><strong>20% discount</strong> on medicines</li>
                                <li><strong>Mental wellness support</strong> through Employee Assistance Program</li>
                                <li><strong>Physical fitness sessions</strong> and health check-ups</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="card mb-2 faq-card" data-category="employee">
                    <div class="card-header" id="h13">
                        <a data-toggle="collapse" href="#c13" aria-expanded="false" class="collapsed faq-question"
                            aria-controls="c13"> What are
                            V-Mart's core values?</a>
                    </div>
                    <div id="c13" class="collapse">
                        <div class="card-body">
                            V-Mart's values are built around four pillars:
                            <ol>
                                <li><strong>Customer Focus:</strong> Identify, fulfil, and exceed customer expectations
                                </li>
                                <li><strong>Ownership:</strong> Take full responsibility and complete tasks with
                                    excellence</li>
                                <li><strong>Growth Mind-set:</strong> Adapt to change, focus on solutions, and
                                    continuous learning</li>
                                <li><strong>Integrity:</strong> Be honest, transparent, and ethical in all dealings</li>
                            </ol>
                        </div>
                    </div>
                </div>

                <div class="card mb-2 faq-card" data-category="employee">
                    <div class="card-header" id="h14">
                        <a data-toggle="collapse" href="#c14" aria-expanded="false" class="collapsed faq-question"
                            aria-controls="c14"> What
                            learning and development opportunities are available?</a>
                    </div>
                    <div id="c14" class="collapse">
                        <div class="card-body">
                            <ul>
                                <li>40 hours of training per employee annually</li>
                                <li>My Learning Plan: Personalized development programs</li>
                                <li>Gurukul: Internal learning platform</li>
                                <li>Competency Certifications</li>
                                <li>360 Feedback and Assessment Development Centre</li>
                                <li>Saarthi Coaching/Mentoring programs</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="card mb-2 faq-card" data-category="employee">
                    <div class="card-header" id="h15">
                        <a data-toggle="collapse" href="#c15" aria-expanded="false" class="collapsed faq-question"
                            aria-controls="c15"> How does
                            the performance review system work?</a>
                    </div>
                    <div id="c15" class="collapse">
                        <div class="card-body">
                            V-Mart uses a <strong>4-point rating scale:</strong>
                            <ul>
                                <li><strong>4 - Exceeds Expectations:</strong> Outstanding performance, star performers
                                </li>
                                <li><strong>3 - Meets Expectations:</strong> Good performance, needs further grooming
                                </li>
                                <li><strong>2 - Needs Improvement:</strong> 3-month coaching period required</li>
                                <li><strong>1 - Below Expectations:</strong> Immediate action required
                                    (termination/PIP/reassessment)</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- WORK ENVIRONMENT & POLICIES: Q16-Q18 -->
                <div class="card mb-2 faq-card" data-category="work">
                    <div class="card-header" id="h16">
                        <a data-toggle="collapse" href="#c16" aria-expanded="false" class="collapsed faq-question"
                            aria-controls="c16"> What is the
                            work from home policy?</a>
                    </div>
                    <div id="c16" class="collapse">
                        <div class="card-body">
                            Employees are entitled to <strong>10 Work From Home days annually.</strong>
                        </div>
                    </div>
                </div>

                <div class="card mb-2 faq-card" data-category="work">
                    <div class="card-header" id="h17">
                        <a data-toggle="collapse" href="#c17" aria-expanded="false" class="collapsed faq-question"
                            aria-controls="c17"> What
                            recognition programs exist?</a>
                    </div>
                    <div id="c17" class="collapse">
                        <div class="card-body">
                            <ul>
                                <li>Quarterly Trendsetters</li>
                                <li>V-Hero Awards</li>
                                <li>Spot Awards</li>
                                <li>Appreciation Cards</li>
                                <li>Value Champions: For displaying V-Mart values</li>
                                <li>Dashing Debut: For top-performing new hires</li>
                                <li>Innov8: For process improvements</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="card mb-2 faq-card" data-category="work">
                    <div class="card-header" id="h18">
                        <a data-toggle="collapse" href="#c18" aria-expanded="false" class="collapsed faq-question"
                            aria-controls="c18"> What
                            festivals and celebrations does V-Mart organize?</a>
                    </div>
                    <div id="c18" class="collapse">
                        <div class="card-body">
                            <strong>V-Celebrate</strong> includes:
                            <ul>
                                <li>Diwali, Christmas, New Year</li>
                                <li>Retail Employees Day</li>
                                <li>Children's Day</li>
                                <li>International Men's Day</li>
                                <li>Karwachauth</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- TECHNOLOGY & SYSTEMS: Q19-Q20 -->
                <div class="card mb-2 faq-card" data-category="technology">
                    <div class="card-header" id="h19">
                        <a data-toggle="collapse" href="#c19" aria-expanded="false" class="collapsed faq-question"
                            aria-controls="c19"> What HR
                            systems does V-Mart use?</a>
                    </div>
                    <div id="c19" class="collapse">
                        <div class="card-body">
                            <strong>Alt Worklife</strong> (HRMS platform) for:
                            <ul>
                                <li>Attendance and regularizations</li>
                                <li>Leave/OD applications</li>
                                <li>Salary slips</li>
                                <li>Reimbursements</li>
                                <li><strong>Alt Recruit:</strong> Recruitment management</li>
                                <li><strong>Alt Learning:</strong> Learning portal</li>
                                <li><strong>Alt Performance:</strong> Performance management</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="card mb-2 faq-card" data-category="technology">
                    <div class="card-header" id="h20">
                        <a data-toggle="collapse" href="#c20" aria-expanded="false" class="collapsed faq-question"
                            aria-controls="c20"> What is
                            Jinie?</a>
                    </div>
                    <div id="c20" class="collapse">
                        <div class="card-body">
                            Jinie is V-Mart's conversational AI interface with workgroups for internal communication and
                            collaboration.
                        </div>
                    </div>
                </div>

                <!-- ETHICS & COMPLIANCE: Q21-Q23 -->
                <div class="card mb-2 faq-card" data-category="ethics">
                    <div class="card-header" id="h21">
                        <a data-toggle="collapse" href="#c21" aria-expanded="false" class="collapsed faq-question"
                            aria-controls="c21"> How can I
                            report ethical concerns?</a>
                    </div>
                    <div id="c21" class="collapse">
                        <div class="card-body">
                            Multiple channels are available:
                            <ul>
                                <li><strong>Email:</strong> <a href="mailto:speakup@vmart.co.in">speakup@vmart.co.in</a>
                                </li>
                                <li><strong>Whistle blower email:</strong> <a
                                        href="mailto:vigilance.officer@vmartretail.com">vigilance.officer@vmartretail.com</a>
                                </li>
                                <li>Contact Ethics Committee members directly</li>
                                <li>Anonymous reporting is allowed</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="card mb-2 faq-card" data-category="ethics">
                    <div class="card-header" id="h22">
                        <a data-toggle="collapse" href="#c22" aria-expanded="false" class="collapsed faq-question"
                            aria-controls="c22"> What is the
                            Ethics Framework?</a>
                    </div>
                    <div id="c22" class="collapse">
                        <div class="card-body">
                            V-Mart's ethics framework consists of:
                            <ul>
                                <li>Company Values</li>
                                <li>Code of Conduct</li>
                                <li>Loss Prevention</li>
                                <li>Prevention of Sexual Harassment</li>
                                <li>Whistle Blower Policy</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="card mb-2 faq-card" data-category="ethics">
                    <div class="card-header" id="h23">
                        <a data-toggle="collapse" href="#c23" aria-expanded="false" class="collapsed faq-question"
                            aria-controls="c23"> What should
                            I know about insider trading?</a>
                    </div>
                    <div id="c23" class="collapse">
                        <div class="card-body">
                            <ul>
                                <li><strong>Do not</strong> communicate unpublished price-sensitive information</li>
                                <li><strong>Do not</strong> trade in company securities during window closure periods
                                </li>
                                <li><strong>Immediate relatives</strong> (spouse, parents, siblings, children) cannot
                                    trade during closure periods</li>
                                <li><strong>Violations</strong> result in disciplinary actions including wage freeze,
                                    suspension, or recovery</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- CONTACT INFORMATION: Q24 -->
                <div class="card mb-2 faq-card" data-category="contact">
                    <div class="card-header" id="h24">
                        <a data-toggle="collapse" href="#c24" aria-expanded="false" class="collapsed faq-question"
                            aria-controls="c24"> Who should
                            I contact for various concerns?</a>
                    </div>
                    <div id="c24" class="collapse">
                        <div class="card-body">
                            <ul>
                                <li><strong>General HR queries:</strong> Through Alt Worklife system</li>
                                <li><strong>Ethics concerns:</strong> <a
                                        href="mailto:speakup@vmart.co.in">speakup@vmart.co.in</a></li>
                                <li><strong>Training/Development:</strong> Your respective manager or HR representative
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- CORE VALUES: Q25 -->
                <div class="card mb-2 faq-card" data-category="core">
                    <div class="card-header" id="h25">
                        <a data-toggle="collapse" href="#c25" aria-expanded="false" class="collapsed faq-question"
                            aria-controls="c25"> What are
                            the 5 Core Values of VMart?</a>
                    </div>
                    <div id="c25" class="collapse">
                        <div class="card-body">
                            <ul>
                                <li>Agility</li>
                                <li>Customer Centricity</li>
                                <li>Commitment</li>
                                <li>Integrity</li>
                                <li>Prudence</li>
                            </ul>
                        </div>
                    </div>
                </div>

            </div>
        </div>
        </div>
    </main>


    <script>




$(function () {
  const $buttons = $('.category-btn');
  const $cards   = $('.faq-card');
  let activeCat  = 'all';

  // ensure everything starts visible
  $cards.show();

  $buttons.on('click', function (e) {
    e.preventDefault();
    const cat = $(this).data('category');
    if (cat === activeCat) return;
    activeCat = cat;

    // active styles
    $buttons.removeClass('category-active');
    $(this).addClass('category-active');

    // close any open collapse before filtering
    $('.collapse.show').collapse('hide');

    const $target = (cat === 'all') ? $cards : $cards.filter('[data-category="'+cat+'"]');
    const $others = $cards.not($target);

    // stop any queued animations to keep things smooth
    $cards.stop(true, true);

    // hide others completely — removes space
    $others.filter(':visible').slideUp(160);

    // show targets
    $target.filter(':hidden').slideDown(200);

    // scroll after animations complete
    $.when($others.promise(), $target.promise()).done(function () {
      $('html, body').stop(true).animate({
        scrollTop: $('.faq-container').offset().top - 20
      }, 220);
    });
  });
});


    </script>

</body>

</html>