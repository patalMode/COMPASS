<?php
$title = "Compass Inc. Terms and Conditions";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title; ?></title>
    <link rel="stylesheet" href="termsandconditionstyles.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700&family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<style>
    /* From Uiverse.io by Admin12121 */ 
.button,
.input,
.select,
.textarea {
  font-family: 'Montserrat', sans-serif;
}

a {
  color: inherit;
}

.modal-container {
  max-height: 650px;
  max-width: 600px;
  margin-left: auto;
  margin-right: auto;
  background-color: #fff;
  border-radius: 16px;
  overflow: hidden;
  display: flex;
  flex-direction: column;
  box-shadow: 0 15px 30px 0 rgba(0, 0, 0, 0.25);
  font-family: 'Montserrat', sans-serif;
}

@media (max-width: 600px) {
  .modal-container {
    width: 90%;
  }
}

.modal-container-header {
  padding: 16px 32px;
  border-bottom: 1px solid #ddd;
  display: flex;
  align-items: center;
  justify-content: space-between;
  background-color: #FFCC66;
}

.modal-container-title {
  display: flex;
  align-items: center;
  gap: 8px;
  line-height: 1;
  font-weight: 700;
  font-size: 1.125;
}

.modal-container-title svg {
  width: 32px;
  height: 32px;
  color:black;
}

.modal-container-body {
  padding: 24px 32px 51px;
  overflow-y: auto;
}

.rtf h1,
.rtf h2,
.rtf h3,
.rtf h4,
.rtf h5,
.rtf h6 {
  font-weight: 700;
}

.rtf h1 {
  font-size: 1.5rem;
  line-height: 1.125;
}

.rtf h2 {
  font-size: 1.25rem;
  line-height: 1.25;
}

.rtf h3 {
  font-size: 1rem;
  line-height: 1.5;
}

.rtf > * + * {
  margin-top: 1em;
}

.rtf > * + :is(h1, h2, h3) {
  margin-top: 2em;
}

.rtf > :is(h1, h2, h3) + * {
  margin-top: 0.75em;
}

.rtf ul,
.rtf ol {
  margin-left: 20px;
  list-style-position: inside;
}

.rtf ol {
  list-style: numeric;
}

.rtf ul {
  list-style: disc;
}

.modal-container-footer {
  padding: 20px 32px;
  display: flex;
  align-items: center;
  justify-content: flex-end;
  border-top: 1px solid #ddd;
  gap: 12px;
  position: relative;
  background-color: #FFCC66;
}

.modal-container-footer:after {
  content: "";
  display: block;
  position: absolute;
  top: -51px;
  left: 24px;
  right: 24px;
  height: 50px;
  flex-shrink: 0;
  background-image: linear-gradient(to top, rgba(255, 255, 255, 0.75), transparent);
  pointer-events: none;
}
.button {
  padding: 12px 20px;
  border-radius: 8px;
  background-color: transparent;
  border: 0;
  font-weight: 600;
  cursor: pointer;
  transition: 0.15s ease;
}

.button.is-primary {
  background-color: black;
  color: #fff;
}

.button.is-primary:hover, .button.is-primary:focus {
  background-color: #FFCC66;
}

.icon-button {
  padding: 0;
  border: 0;
  background-color: transparent;
  width: 40px;
  height: 40px;
  display: flex;
  align-items: center;
  justify-content: center;
  line-height: 1;
  cursor: pointer;
  border-radius: 8px;
  transition: 0.15s ease;
}

.icon-button svg {
  width: 24px;
  height: 24px;
}

.icon-button:hover, .icon-button:focus {
  background-color: #dfdad7;
}

</style>
<body>
    <!-- From Uiverse.io by Admin12121 --> 
<div class="modal">
	<article class="modal-container">
		<header class="modal-container-header">
			<span class="modal-container-title">
				<svg aria-hidden="true" height="24" width="24" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
					<path d="M0 0h24v24H0z" fill="none"></path>
					<path d="M14 9V4H5v16h6.056c.328.417.724.785 1.18 1.085l1.39.915H3.993A.993.993 0 0 1 3 21.008V2.992C3 2.455 3.449 2 4.002 2h10.995L21 8v1h-7zm-2 2h9v5.949c0 .99-.501 1.916-1.336 2.465L16.5 21.498l-3.164-2.084A2.953 2.953 0 0 1 12 16.95V11zm2 5.949c0 .316.162.614.436.795l2.064 1.36 2.064-1.36a.954.954 0 0 0 .436-.795V13h-5v3.949z" fill="currentColor"></path>
				</svg>
				Compass Inc. Terms and Conditions
			</span>
		</header>
		<section class="modal-container-body rtf">
            <section>
            <h2>General Information</h2>
            <p>Welcome to Compass Inc. By accessing or using our services, you agree to comply with and be bound by these Terms and Conditions.</p>
        </section>
        <section>
            <h2>Booking and Payment</h2>
            <p>All bookings must be made through our official channels. Payments are due at the time of booking and must be completed before services are rendered.</p>
        </section>
        <section>
            <h2>Cancellations and Refunds</h2>
            <p>Cancellations must be requested at least 24 hours before the scheduled service. Refunds will be processed according to our refund policy.</p>
        </section>
        <section>
            <h2>Privacy Policy</h2>
            <p>Your privacy is important to us. Please review our Privacy Policy to understand how we collect, use, and protect your information.</p>
        </section>
        <section>
            <h2>Limitation of Liability</h2>
            <p>Compass Inc. is not liable for any indirect, incidental, or consequential damages arising from the use of our services.</p>
        </section>
        <section>
            <h2>Governing Law</h2>
            <p>These Terms and Conditions are governed by the laws of the Philippines.</p>
        </section>
        <section>
            <h2>Contact Information</h2>
            <p>If you have any questions about these Terms and Conditions, please contact us at support@compassinc.com.</p>
        </section>
		</section>	

        </section>
		<footer class="modal-container-footer">
			<a href="LoginUI.php?show=register">
    <button class="button is-primary">Go Back</button>
    </a>
		</footer>
</article>
</div>
</body>
</html>