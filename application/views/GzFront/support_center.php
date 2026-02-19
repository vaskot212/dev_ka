<?php require 'component/header.php'; ?>

<style>
		.header-hero {
		background-image: linear-gradient(135deg, #0081bc, #002f7f, #002f7f, #0081bc);
		color: #fff;
		text-align: center;
	}
	.sticky-nav {
		position: sticky;
		top: 0;
		z-index: 20;
		background: #ffffff;
		border-bottom: 1px solid #e5e7eb;
		padding: 16px 0px;
	}

	.support-nav .nav-link {
		color: #6b7280;
		padding: 12px 20px;
		font-weight: 500;
	}

	.support-nav .nav-link.active {
		color: #0F2146;
		border-bottom: 3px solid #0F2146;
		border-radius: 0;
	}

	.section-block {
		display: none;
		padding: 80px 0;
		min-height: 600px;
	}
	.section-block.active {
		display: block;
	}

	.guide-card {
		border: 1px solid #eef0f3;
		border-radius: 12px;
		transition: box-shadow 0.2s ease;
	}

	.guide-card:hover {
		box-shadow: 0 4px 20px rgba(0,0,0,0.04);
	}

	.icon-wrapper {
		background: #f5f7fa;
		width: 54px;
		height: 54px;
		border-radius: 12px;
	}
	/* Container spacing */
	.pill-nav {
	gap: 8px;
	}

	/* Base pill */
	.pill-nav .nav-link {
		padding: 10px 22px;
		border-radius: 12px;
		font-weight: 500;
		color: #0F2146;
		transition: 0.25s ease;
	}

	/* Hover */
	.pill-nav .nav-link:hover {
		background: #f0f8ff;
		color: #0081BC;
	}

	/* Active pill */
	.pill-nav .nav-link.active {
	color: #fff !important;
	border: none;
	background: linear-gradient(135deg, #0081bc, #002f7f);
	box-shadow: 0 3px 10px rgba(0,0,0,0.15);
	}
	.info-card:hover {
		transform: translateY(-4px);
		box-shadow: 0 12px 28px rgba(0, 129, 188, 0.15);
	}
	.info-card {
		background: white;
		border-radius: 16px;
		padding: 32px;
		box-shadow: 0 2px 12px rgba(15, 33, 70, 0.08);
		height: 100%;
		transition: all 0.3s
		ease;
	}
		/* PREVIEW MODE (3 lines only) */
		.info-card-text {
		display: -webkit-box;
		-webkit-line-clamp: 3;
		-webkit-box-orient: vertical;
		overflow: hidden;
		max-height: 75px;
		transition: max-height 0.4s ease, -webkit-line-clamp 0.4s ease;
		}

		/* EXPANDED MODE */
		.info-card.expanded .info-card-text {
		-webkit-line-clamp: unset;
		max-height: 2000px; /* αρκετά μεγάλο */
		}

		/* Read More button */
		.read-more-btn {
		margin-top: 10px;
		cursor: pointer;
		font-weight: 500;
		color: #0081BC;
		display: inline-block;
		}

		.read-more-btn:hover {
		color: #005f8a;
		}


		/* MOBILE STICKY NAV FIX */
		@media (max-width: 768px) {
		.sticky-nav {
			padding: 6px 0;
		}

		.pill-nav {
			overflow-x: auto;
			white-space: nowrap;
			padding-bottom: 4px;
			scrollbar-width: none; /* Hide scrollbar (Firefox) */
		}

		.pill-nav::-webkit-scrollbar {
			display: none; /* Hide scrollbar (Chrome/Safari) */
		}

		.pill-nav .nav-link {
			font-size: 14px;
			padding: 8px 14px;
			border-radius: 10px;
			margin-right: 6px;
			display: inline-flex;
		}
		}

</style>
<!-- HERO -->
<section class="header-hero py-5 text-center text-white">
  <div class="container">
    <h1 class="fw-bold mb-3">Support Center</h1>
    <p class="lead mx-auto" style="max-width:720px;">
      All the help, guides, and useful resources you need all in one place.
    </p>
  </div>
</section>

<!-- STICKY NAV -->
<div class="sticky-nav shadow-sm">
  <div class="container">
    <ul class="nav pill-nav justify-content-center" id="supportTabs">
      <li class="nav-item"><a class="nav-link active" data-section="ready">Get Ready to Rent</a></li>
      <li class="nav-item"><a class="nav-link" data-section="book">Book Your Ride</a></li>
      <li class="nav-item"><a class="nav-link" data-section="pickup">Pickup Made Easy</a></li>
      <li class="nav-item"><a class="nav-link" data-section="help">Need Help?</a></li>
      <li class="nav-item"><a class="nav-link" data-section="dropoff">Drop-off & Goodbye</a></li>
      <li class="nav-item"><a class="nav-link" data-section="know">Need-to-Know Stuff</a></li>
    </ul>
  </div>
</div>


<!-- CONTENT -->
<div class="container py-5">

  <!-- SECTION: Get Ready -->
  <div id="section-ready" class="section-block active">
    <h2 class="fw-bold mb-4 text-center gradient-text">Get Ready to Rent</h2>
    <div class="row g-4">
<div class="col-md-4">
  <div class="info-card">
    <h4 class="gradient-text">Valid Driver's License</h4>
    <div class="info-card-text">
		<p>You must present a valid driver’s license held for at least one year. International visitors may need an IDP.
		To rent a car, you must present a valid physical driver's license from your home country, typically held for a minimum of one year. An International Driving Permit (IDP) may also be required depending on where your license was issued and the specific rental company's policy.
		</p>
		<p>
			Key Requirements
			Valid Driver's License: You must present the original, physical license at the time of pickup (no digital copies). It needs to be valid for the entire rental period.
			Driving Experience & Age: Most companies require drivers to be at least 21 to 23 years old and to have held their license for a minimum of 1-2 years. Surcharges often apply for drivers under 25, and age maximums (e.g., 75 years old) may exist.
		</p>
		<p>Other Documents: You will also need a valid passport or national ID and a major credit card in the primary driver's name for the security deposit.</p>
	</div>
	<span class="read-more-btn">Read more</span>
  </div>
</div>

<div class="col-md-4">
  <div class="info-card">
    <h4 class="gradient-text">Minimum Age</h4>
    <div class="info-card-text">A minimum age is the legally set lowest age a person must be to do something, like vote, drive, work, or consent to activities, varying widely by country and specific activity (e.g., 18 for voting in many places, different ages for driving or working) to reflect societal views on maturity, responsibility, and child protection. These ages protect children from harm and exploitation, covering areas like labor (often 15+ with exceptions), marriage, criminal responsibility, and even digital access</div>
	<span class="read-more-btn">Read more</span>
  </div>
</div>

<div class="col-md-4">
  <div class="info-card">
    <h4 class="gradient-text">Payment Requirements</h4>
    <div class="info-card-text">A major credit card in the driver’s name is required. Debit cards may require additional verification.</div>
	<span class="read-more-btn">Read more</span>
  </div>
</div>

<div class="col-md-4">
  <div class="info-card">
    <h4 class="gradient-text">Security Deposit</h4>
    <div class="info-card-text">A refundable deposit will be held on your card at vehicle pickup and released at return.</div>
	<span class="read-more-btn">Read more</span>
  </div>
</div>

<div class="col-md-4">
  <div class="info-card">
    <h4 class="gradient-text">Required Documents</h4>
    <div class="info-card-text">Please bring your driver’s license, passport/ID, booking confirmation, and payment card.</div>
	<span class="read-more-btn">Read more</span>
  </div>
</div>

<div class="col-md-4">
  <div class="info-card">
    <h4 class="gradient-text">Driving in Greece</h4>
    <div class="info-card-text">Learn about road signs, speed limits, tolls, and local driving habits before your trip.</div>
	<span class="read-more-btn">Read more</span>
  </div>
</div>

    </div>
  </div>

  <!-- SECTION: Book -->
  <div id="section-book" class="section-block">
    <h2 class="fw-bold mb-4 text-center gradient-text">Book Your Ride</h2>
    <div class="row g-4">
<div class="col-md-4">
  <div class="info-card">
    <h4 class="gradient-text">How to Book</h4>
    <div class="info-card-text">Select your dates, location, and vehicle to instantly confirm your reservation.</div>
	<span class="read-more-btn">Read more</span>
  </div>
</div>

<div class="col-md-4">
  <div class="info-card">
    <h4 class="gradient-text">Booking Confirmation</h4>
    <div class="info-card-text">After booking, you will receive an email with all rental details and instructions.</div>
	<span class="read-more-btn">Read more</span>
  </div>
</div>

<div class="col-md-4">
  <div class="info-card">
    <h4 class="gradient-text">Modify Your Booking</h4>
    <div class="info-card-text">You may change dates, car type, or extras based on availability.</div>
	<span class="read-more-btn">Read more</span>
  </div>
</div>

<div class="col-md-4">
  <div class="info-card">
    <h4 class="gradient-text">Cancel Your Booking</h4>
    <div class="info-card-text">Cancellations are allowed according to your selected rate plan and policy terms.</div>
	<span class="read-more-btn">Read more</span>
  </div>
</div>

<div class="col-md-4">
  <div class="info-card">
    <h4 class="gradient-text">Choosing the Right Car</h4>
    <div class="info-card-text">Understand space, luggage capacity, fuel type, and transmission to pick the ideal vehicle.</div>
	<span class="read-more-btn">Read more</span>
  </div>
</div>

<div class="col-md-4">
  <div class="info-card">
    <h4 class="gradient-text">Optional Extras</h4>
    <div class="info-card-text">Add child seats, GPS, WiFi, or additional drivers during the booking process.</div>
	<span class="read-more-btn">Read more</span>
  </div>
</div>

    </div>
  </div>

  <!-- SECTION: Pickup -->
  <div id="section-pickup" class="section-block">
    <h2 class="fw-bold mb-4 text-center gradient-text">Pickup Made Easy</h2>
    <div class="row g-4">
<div class="col-md-4">
  <div class="info-card">
    <h4 class="gradient-text">Pickup Instructions</h4>
    <div class="info-card-text">Follow our step-by-step guide to reach the meeting point or rental desk.</div>
	<span class="read-more-btn">Read more</span>
  </div>
</div>

<div class="col-md-4">
  <div class="info-card">
    <h4 class="gradient-text">Airport Meet & Greet</h4>
    <div class="info-card-text">Our staff will wait for you at the arrival hall holding a sign with your name.</div>
	<span class="read-more-btn">Read more</span>
  </div>
</div>

<div class="col-md-4">
  <div class="info-card">
    <h4 class="gradient-text">Required at Pickup</h4>
    <div class="info-card-text">Bring your documents, credit card, and confirmation email to finalize the rental.</div>
	<span class="read-more-btn">Read more</span>
  </div>
</div>

<div class="col-md-4">
  <div class="info-card">
    <h4 class="gradient-text">Car Inspection</h4>
    <div class="info-card-text">Together with our agent, you will review the car’s condition before driving away.</div>
	<span class="read-more-btn">Read more</span>
  </div>
</div>

<div class="col-md-4">
  <div class="info-card">
    <h4 class="gradient-text">Fuel Level</h4>
    <div class="info-card-text">The fuel level is recorded at pickup—please return the vehicle at the same level.</div>
	<span class="read-more-btn">Read more</span>
  </div>
</div>

<div class="col-md-4">
  <div class="info-card">
    <h4 class="gradient-text">Need Directions?</h4>
    <div class="info-card-text">We provide route suggestions, maps, and tips for navigating the area.</div>
	<span class="read-more-btn">Read more</span>
  </div>
</div>

  </div>
    </div>

  <!-- SECTION: Help -->
  <div id="section-help" class="section-block">
    <h2 class="fw-bold mb-4 text-center gradient-text">Need Help?</h2>
    <div class="row g-4">
<div class="col-md-4">
  <div class="info-card">
    <h4 class="gradient-text">24/7 Emergency Line</h4>
    <div class="info-card-text">Call us anytime for accidents, breakdowns, or urgent issues.</div>
	<span class="read-more-btn">Read more</span>
  </div>
</div>

<div class="col-md-4">
  <div class="info-card">
    <h4 class="gradient-text">Roadside Assistance</h4>
    <div class="info-card-text">We offer support for flat tires, battery issues, and car malfunctions.</div>
	<span class="read-more-btn">Read more</span>
  </div>
</div>

<div class="col-md-4">
  <div class="info-card">
    <h4 class="gradient-text">Accident Procedure</h4>
    <div class="info-card-text">Learn what to do in case of an accident, including reporting and documentation.</div>
	<span class="read-more-btn">Read more</span>
  </div>
</div>

<div class="col-md-4">
  <div class="info-card">
    <h4 class="gradient-text">Lost & Found</h4>
    <div class="info-card-text">If you forgot something inside the car, contact our team immediately.</div>
	<span class="read-more-btn">Read more</span>
  </div>
</div>

<div class="col-md-4">
  <div class="info-card">
    <h4 class="gradient-text">Customer Support</h4>
    <div class="info-card-text">Reach us by phone, chat, or email for assistance with your rental.</div>
	<span class="read-more-btn">Read more</span>
  </div>
</div>

<div class="col-md-4">
  <div class="info-card">
    <h4 class="gradient-text">Common Issues</h4>
    <div class="info-card-text">Solutions to frequently encountered rental questions and problems.</div>
	<span class="read-more-btn">Read more</span>
  </div>
</div>

    </div>
  </div>

  <!-- SECTION: Dropoff -->
  <div id="section-dropoff" class="section-block">
    <h2 class="fw-bold mb-4 text-center gradient-text">Drop-off & Goodbye</h2>
    <div class="row g-4">
		<div class="col-md-4">
		<div class="info-card">
			<h4 class="gradient-text">Return Instructions</h4>
			<div class="info-card-text">Follow the map or guidance to the correct return location.</div>
			<span class="read-more-btn">Read more</span>
		</div>
		</div>

		<div class="col-md-4">
		<div class="info-card">
			<h4 class="gradient-text">Fuel Return Policy</h4>
			<div class="info-card-text">Return the vehicle with the same fuel level as at pickup.</div>
			<span class="read-more-btn">Read more</span>
		</div>
		</div>

		<div class="col-md-4">
		<div class="info-card">
			<h4 class="gradient-text">Late Return Info</h4>
			<div class="info-card-text">Additional fees may apply for returns past the scheduled time.</div>
			<span class="read-more-btn">Read more</span>
		</div>
		</div>

		<div class="col-md-4">
		<div class="info-card">
			<h4 class="gradient-text">Final Inspection</h4>
			<div class="info-card-text">Our team will inspect the car and close the rental agreement.</div>
			<span class="read-more-btn">Read more</span>
		</div>
		</div>

		<div class="col-md-4">
		<div class="info-card">
			<h4 class="gradient-text">Deposit Release</h4>
			<div class="info-card-text">Your security deposit will be automatically released after return.</div>
			<span class="read-more-btn">Read more</span>
		</div>
		</div>

		<div class="col-md-4">
		<div class="info-card">
			<h4 class="gradient-text">Need a Ride?</h4>
			<div class="info-card-text">We can assist with directions, airport transfers, or taxi services.</div>
			<span class="read-more-btn">Read more</span>
		</div>
		</div>

    </div>
  </div>

  <!-- SECTION: Know Stuff -->
  <div id="section-know" class="section-block">
    <h2 class="fw-bold mb-4 text-center gradient-text">Need-to-Know Stuff</h2>
    <div class="row g-4">
		<div class="col-md-4">
		<div class="info-card">
			<h4 class="gradient-text">Insurance Options</h4>
			<div class="info-card-text">Understand CDW, Full Protection, and liability coverage.</div>
			<span class="read-more-btn">Read more</span>
		</div>
		</div>

		<div class="col-md-4">
		<div class="info-card">
			<h4 class="gradient-text">Traffic Rules</h4>
			<div class="info-card-text">Learn about local road regulations, speed limits, and fines.</div>
			<span class="read-more-btn">Read more</span>
		</div>
		</div>

		<div class="col-md-4">
		<div class="info-card">
			<h4 class="gradient-text">Luggage Capacity</h4>
			<div class="info-card-text">Check how much space your vehicle offers before traveling.</div>
			<span class="read-more-btn">Read more</span>
		</div>
		</div>

		<div class="col-md-4">
		<div class="info-card">
			<h4 class="gradient-text">Toll Roads</h4>
			<div class="info-card-text">Information on toll highways and payment methods in Greece.</div>
			<span class="read-more-btn">Read more</span>
		</div>
		</div>

		<div class="col-md-4">
		<div class="info-card">
			<h4 class="gradient-text">Fuel Types</h4>
			<div class="info-card-text">Know whether your car requires diesel, unleaded, or hybrid charging.</div>
			<span class="read-more-btn">Read more</span>
		</div>
		</div>

		<div class="col-md-4">
		<div class="info-card">
			<h4 class="gradient-text">Extra Equipment</h4>
			<div class="info-card-text">Child seats, WiFi routers, snow chains, and more optional gear.</div>
			<span class="read-more-btn">Read more</span>
		</div>
		</div>

    </div>
  </div>

</div>

<script>
	document.querySelectorAll("#supportTabs .nav-link").forEach(link => {
	link.addEventListener("click", () => {

		// Activate tab styling
		document.querySelectorAll("#supportTabs .nav-link")
		.forEach(nav => nav.classList.remove("active"));
		link.classList.add("active");

		// Hide all sections
		document.querySelectorAll(".section-block")
		.forEach(sec => sec.classList.remove("active"));

		// Show correct section
		const target = document.querySelector("#section-" + link.dataset.section);
		target.classList.add("active");

		// Scroll to sticky navigation position
		const stickyNav = document.querySelector('.sticky-nav');
		const offsetTop = stickyNav.offsetTop;

		window.scrollTo({
		top: offsetTop - 10,
		behavior: "smooth"
		});
	});
	});

		document.querySelectorAll('.read-more-btn').forEach(btn => {
		btn.addEventListener('click', () => {

			const card = btn.closest('.info-card');
			card.classList.toggle('expanded');

			btn.textContent = card.classList.contains('expanded')
			? "Read less"
			: "Read more";
		});
		});


</script>

