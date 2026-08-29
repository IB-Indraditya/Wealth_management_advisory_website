<section class="py-5 bg-light d-ins">
  <div class="container">

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4">
      <div>
        <h2 class="fw-bold mb-1 text-center">Insights & Research</h2>
        <p class="text-muted mb-0">
          Timely market perspectives, in-depth analysis, and investor education.
        </p>
      </div>
      <a href="research.php" class="btn btn-outline-primary mt-3 mt-md-0">
        View All Insights
      </a>
    </div>

    <div class="row g-4">

      <!-- Market Commentary -->
      <div class="col-md-4">
        <div class="insight-card h-100">
          <div class="insight-tag">Market Commentary</div>
          <h6 class="fw-semibold mt-3">
            Navigating Market Volatility in a Changing Interest Rate Environment
          </h6>
          <p class="small text-muted">
            A concise view on current market trends and key factors influencing
            equity and debt markets.
          </p>
          <a href="#" class="fw-semibold text-decoration-none">
            Read Commentary →
          </a>
        </div>
      </div>

      <!-- Articles / Reports -->
      <div class="col-md-4">
        <div class="insight-card h-100">
          <div class="insight-tag">Articles & Reports</div>
          <h6 class="fw-semibold mt-3">
            Portfolio Construction: Balancing Growth and Risk
          </h6>
          <p class="small text-muted">
            An overview of asset allocation principles and how diversification
            helps manage risk over market cycles.
          </p>
          <a href="#" class="fw-semibold text-decoration-none">
            Read Article →
          </a>
        </div>
      </div>

      <!-- Education -->
      <div class="col-md-4">
        <div class="insight-card h-100">
          <div class="insight-tag">Investor Education</div>
          <h6 class="fw-semibold mt-3">
            Understanding Risk Profiles and Investment Time Horizons
          </h6>
          <p class="small text-muted">
            A beginner-friendly guide to aligning investments with financial goals
            and risk tolerance.
          </p>
          <a href="#" class="fw-semibold text-decoration-none">
            Learn More →
          </a>
        </div>
      </div>

    </div>
  </div>
</section>
<style>
.insight-card {
  background: #ffffff;
  padding: 28px 24px;
  border-radius: 14px;
  box-shadow: 0 8px 22px rgba(0,0,0,0.06);
  transition: all 0.3s ease;
}

.insight-card:hover {
  transform: translateY(-6px);
  box-shadow: 0 16px 32px rgba(0,0,0,0.12);
}
.shadow-cs{
  box-shadow: 0 16px 32px rgba(0,0,0,.5);
}

.insight-tag {
  display: inline-block;
  font-size: 0.75rem;
  font-weight: 600;
  color: #0d6efd;
  background: rgba(13,110,253,0.1);
  padding: 5px 10px;
  border-radius: 20px;
}
.bg-mb{
  background: url("https://www.lincad.co.uk/wp-content/uploads/2022/08/contact-us-scaled-1.jpg");
  background-size: cover;
  padding: 200px 0 60px;
  position: relative;
  color: #fff;
  background-attachment: fixed;
  /* height: 540px; */
  width: 96% !important;
  align-item: center;
  margin: 0 auto;
}

</style>
<section class="py-5 mt-4 bg-mb text-white mx-auto rounded-1 mb-3 shadow-cs" style="width: 96%;">
  <div class="container">

    <div class="row align-items-center g-2">

      <!-- Left Content -->
      <div class="col-md-6">
        <h2 class="fw-bold mb-3 animate__animated animate__fadeInUp">Speak With an Advisor</h2>
        <p class="mb-4 animate__animated animate__fadeInUp">
          Have questions about your financial goals or investment approach?
          Connect with an advisor for a structured and confidential discussion.
        </p>

        <ul class="list-unstyled animate__animated animate__fadeInUp">
          <li class="mb-2">✔ No obligation conversation</li>
          <li class="mb-2">✔ Client-focused guidance</li>
          <li>✔ Confidential & transparent process</li>
        </ul>
      </div>

      <!-- Right Form -->
      <div class="col-md-6">
        <div class="card shadow border-0">
          <div class="card-body p-4">

            <h5 class="fw-semibold mb-3 animate__animated animate__fadeInUp">Request a Consultation</h5>

            <form action="lead-submit.php" method="post" class="animate__animated animate__fadeIn">

              <div class="mb-3 ">
                <label class="form-label">Full Name</label>
                <input type="text" name="name" class="form-control" required>
              </div>

              <div class="mb-3">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control" required>
              </div>

              <div class="mb-3">
                <label class="form-label">Phone Number</label>
                <input type="tel" name="phone" class="form-control">
              </div>

              <div class="mb-3">
                <label class="form-label">Message (Optional)</label>
                <textarea name="message" rows="3" class="form-control"></textarea>
              </div>

              <button type="submit" class="btn btn-primary w-100">
                Request Consultation
              </button>

              <p class="small text-muted mt-2 mb-0">
                Your information will be used only to respond to your inquiry.
              </p>

            </form>

          </div>
        </div>
      </div>

    </div>
  </div>
</section>
