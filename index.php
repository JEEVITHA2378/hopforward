<?php
require_once 'includes/config.php';
$page_title = 'Home';

// Fetch causes for the home section
$db     = getDB();
$causes = $db->query("SELECT * FROM causes WHERE is_active=1 ORDER BY id LIMIT 3")->fetchAll();

// Fetch testimonials
$testimonials = $db->query("SELECT * FROM testimonials WHERE is_active=1 ORDER BY id")->fetchAll();

// Impact stats (combined)
$totalDonated  = $db->query("SELECT COALESCE(SUM(amount),0) FROM donations")->fetchColumn();
$totalVolunteers = $db->query("SELECT COUNT(*) FROM volunteers")->fetchColumn();
?>
<?php require_once 'includes/header.php'; ?>

<!-- ── HERO ─────────────────────────────────────────────── -->
<section class="hero">
  <div class="container">
    <div class="hero__content">
      <div class="hero__eyebrow fade-up">Registered NGO · Est. 2010</div>
      <h1 class="fade-up fade-up-1">
        Turning <em>Compassion</em><br>Into Lasting Change
      </h1>
      <p class="hero__sub fade-up fade-up-2">
        HopeHarbor works at the intersection of humanity and action — bringing clean water, education, healthcare, and opportunity to those who need it most.
      </p>
      <div class="hero__cta fade-up fade-up-3">
        <a href="<?= SITE_URL ?>/pages/donate.php" class="btn btn--accent btn--lg"><i class="fa fa-heart"></i> Donate Now</a>
        <a href="<?= SITE_URL ?>/pages/causes.php" class="btn btn--white btn--lg"><i class="fa fa-compass"></i> Our Causes</a>
      </div>
    </div>
  </div>
  <div class="hero__stats fade-up fade-up-4">
    <div class="hero__stat-card">
      <div class="num">₹<?= number_format($totalDonated/100000, 1) ?>L+</div>
      <div class="lbl">Funds Raised</div>
    </div>
    <div class="hero__stat-card">
      <div class="num">50K+</div>
      <div class="lbl">Lives Touched</div>
    </div>
    <div class="hero__stat-card">
      <div class="num"><?= max($totalVolunteers, 320) ?>+</div>
      <div class="lbl">Volunteers</div>
    </div>
    <div class="hero__stat-card">
      <div class="num">6</div>
      <div class="lbl">Active Causes</div>
    </div>
  </div>
</section>

<!-- ── WHY US ─────────────────────────────────────────────── -->
<section class="bg-warm">
  <div class="container center">
    <div class="section-label">Why HopeHarbor</div>
    <h2 class="section-title">Guided by Integrity. Driven by Impact.</h2>
    <p class="section-sub">Every rupee is tracked, every story is real, and every intervention is measured. Here's how we're different.</p>
    <div class="values-grid mt-32">
      <?php
      $values = [
        ['🔍','bg:#fff3e0;color:#e65100','Full Transparency','100% of donations are accounted for with quarterly audited reports and real-time fund dashboards.'],
        ['🌍','bg:#e8f5e9;color:#2e7d32','Ground-Level Reach','Our teams live in the communities they serve — no intermediaries, no assumptions, just genuine care.'],
        ['📊','bg:#e3f2fd;color:#1565c0','Measured Change','We set SMART goals, track progress rigorously, and share both successes and failures publicly.'],
        ['🤝','bg:#fce4ec;color:#880e4f','Community Co-Design','Beneficiaries co-design every programme so solutions are adopted, owned, and sustained locally.'],
      ];
      foreach($values as $v): ?>
      <div class="card value-card reveal">
        <div class="icon-wrap" style="<?= $v[1] ?>"><span style="font-size:1.6rem"><?= $v[0] ?></span></div>
        <h3><?= $v[2] ?></h3>
        <p><?= $v[3] ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ── FEATURED CAUSES ────────────────────────────────────── -->
<section>
  <div class="container">
    <div class="section-label">Active Causes</div>
    <h2 class="section-title">Where Your Support Goes</h2>
    <p class="section-sub">Real campaigns with transparent goals. Watch your contribution fill the bar in real time.</p>
    <div class="causes-grid">
      <?php foreach($causes as $c):
        $pct = $c['goal_amount'] > 0 ? round(($c['raised_amount']/$c['goal_amount'])*100,1) : 0;
        $icons = ['💧','📚','👩','🍲','🏥','🌳'];
        $i     = array_search($c['id'], array_column($causes,'id'));
      ?>
      <div class="card cause-card reveal">
        <div class="cause-card__thumb">
          <span><?= $icons[($c['id']-1)%6] ?></span>
          <span class="cause-card__badge"><?= $pct ?>% funded</span>
        </div>
        <div class="cause-card__body">
          <h3><?= htmlspecialchars($c['title']) ?></h3>
          <p><?= htmlspecialchars(substr($c['description'],0,130)) ?>…</p>
          <div class="progress-wrap">
            <div class="progress-labels">
              <span class="raised">₹<?= number_format($c['raised_amount']) ?> raised</span>
              <span class="goal">Goal: ₹<?= number_format($c['goal_amount']) ?></span>
            </div>
            <div class="progress-bar">
              <div class="progress-fill" data-pct="<?= $pct ?>"></div>
            </div>
          </div>
          <a href="<?= SITE_URL ?>/pages/donate.php?cause=<?= urlencode($c['title']) ?>" class="btn btn--primary" style="width:100%;justify-content:center">
            <i class="fa fa-heart"></i> Donate to This Cause
          </a>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <div class="center mt-32">
      <a href="<?= SITE_URL ?>/pages/causes.php" class="btn btn--outline btn--lg">View All Causes <i class="fa fa-arrow-right"></i></a>
    </div>
  </div>
</section>

<!-- ── IMPACT STATS ───────────────────────────────────────── -->
<section style="background:linear-gradient(135deg,#fdf0e0,#fce8d5)">
  <div class="container center">
    <div class="section-label">Our Impact</div>
    <h2 class="section-title">Numbers That Matter</h2>
    <p class="section-sub">These are not projections — every number is a verified, reported outcome from our field teams.</p>
    <div class="impact-grid">
      <?php
      $stats = [
        ['💧','50,000+','Families','receive clean drinking water daily',50000],
        ['📚','12,400','Children', 'enrolled in sponsored education',12400],
        ['👩','3,200',  'Women',   'achieved financial independence',3200],
        ['🍲','10,000', 'Meals',   'served every single day',10000],
        ['🏥','28,000', 'Patients','treated at free medical camps',28000],
        ['🌳','1,00,000','Trees',  'planted and growing',100000],
      ];
      foreach($stats as $s): ?>
      <div class="impact-item reveal">
        <div class="icon"><?= $s[0] ?></div>
        <div class="count" data-target="<?= $s[4] ?>">0</div>
        <div class="unit"><?= $s[2] ?></div>
        <p><?= $s[3] ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ── TESTIMONIALS ───────────────────────────────────────── -->
<section class="testimonials">
  <div class="container center">
    <div class="section-label">Voices of Change</div>
    <h2 class="section-title">Stories That Inspire Action</h2>
    <p class="section-sub">From donors and volunteers to the families we serve — hear directly from the people at the heart of HopeHarbor.</p>

    <div class="testimonial-carousel">
      <div class="testimonial-track">
        <?php foreach($testimonials as $t): ?>
        <div class="testimonial-slide">
          <div class="testimonial-card">
            <div class="stars"><?= str_repeat('★', $t['rating']) ?></div>
            <blockquote>"<?= htmlspecialchars($t['content']) ?>"</blockquote>
            <div class="author">
              <div class="avatar"><?= htmlspecialchars($t['avatar_initials']) ?></div>
              <div class="author-info">
                <h4><?= htmlspecialchars($t['author_name']) ?></h4>
                <span><?= htmlspecialchars($t['author_role']) ?></span>
              </div>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
      <div class="carousel-controls">
        <button class="carousel-btn prev"><i class="fa fa-chevron-left"></i></button>
        <div class="carousel-dots">
          <?php for($i=0;$i<count($testimonials);$i++): ?>
          <button class="carousel-dot <?= $i===0?'active':'' ?>"></button>
          <?php endfor; ?>
        </div>
        <button class="carousel-btn next"><i class="fa fa-chevron-right"></i></button>
      </div>
    </div>
  </div>
</section>

<!-- ── CTA BAND ───────────────────────────────────────────── -->
<section class="cta-band">
  <div class="container">
    <h2>Ready to Make a Difference Today?</h2>
    <p>Join 5,000+ supporters who are creating real, lasting change across India.</p>
    <div class="cta-row">
      <a href="<?= SITE_URL ?>/pages/donate.php"  class="btn btn--white btn--lg"><i class="fa fa-heart"></i> Donate Now</a>
      <a href="<?= SITE_URL ?>/pages/contact.php" class="btn btn--outline btn--lg" style="border-color:#fff;color:#fff"><i class="fa fa-hand-holding-heart"></i> Volunteer With Us</a>
    </div>
  </div>
</section>

<?php require_once 'includes/footer.php'; ?>
