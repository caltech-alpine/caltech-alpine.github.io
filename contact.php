<?php
/**
 * Contact: a question, and the address that answers it.
 *
 * ITS OWN PAGE SINCE 2026-12-17 (Kyle: "the contact page not even being its
 * own - a little annoying"). It was a section at the bottom of About, reached
 * by a menu item that scrolled past the officer roster to get there. The GSC
 * site made the same move and states the rule this page follows: Contact is a
 * ROUTER, question -> inbox, not a third overview of who the club is. So there
 * is no roster here and no description of the club; the officer cards stay on
 * About. A last row, "A trip, a climb or a talk -> The officer who runs it",
 * linking to that roster, was cut the same day (Kyle: remove it).
 *
 * Every address comes from somewhere else and is written nowhere here:
 *   includes/config.php  links.officers, links.secretary
 *   data/roles.csv +     the gear and partnerships rows, via
 *   data/assignments.csv alpine_role_contact(), which falls back to the
 *                        officers' mailbox when the job is empty
 * So an election changes this page without anybody editing it.
 *
 * Old links to about.php#contact land here: assets/js/site.js forwards them.
 */

require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/officers.php';
require_once __DIR__ . '/includes/roles.php';
require_once __DIR__ . '/includes/partials.php';

$PAGE = array(
    'title'       => 'Contact',
    'description' => 'How to reach the Caltech Alpine Club officers: general questions, '
                   . 'membership, gear reservations, the IKON Pass and club deals, and sponsorship.',
    'nav'         => 'contact.php',
);

$gear    = alpine_role_contact('gear');
$partner = alpine_role_contact('partnerships');

/* One row per question, and the label IS the question, in the words a visitor
   would use (the GSC Contact page's 'topic' line: "Housing, well-being, and
   quality of life", not "Advocacy"). 'note' is optional. An address that repeats the row
   above it (an empty job falling back to the officers' mailbox) is dropped,
   because two rows that send you to the same place are one row. */
$routes = array(
    array('ask' => 'Anything about the club, or not sure who to ask', 'email' => cfg('links.officers')),
);
if (cfg('links.secretary')) {
    $routes[] = array(
        'ask'   => 'Joining the club, or a question about membership',
        'email' => cfg('links.secretary'),
    );
}
$routes[] = array('ask' => 'Reserving club climbing, ice or packrafting gear',
                  'email' => $gear['email'],
                  'note' => $gear['name'] !== '' ? $gear['name'] . ', ' . $gear['title'] : '');
$routes[] = array('ask' => 'The IKON Pass, club deals, or sponsoring the club', 'email' => $partner['email'],
                  'note' => $partner['name'] !== '' ? $partner['name'] . ', ' . $partner['title'] : '');

$seen = array();
$routes = array_values(array_filter($routes, function ($r) use (&$seen) {
    if ($r['email'] === '' || isset($seen[$r['email']])) { return false; }
    $seen[$r['email']] = true;
    return true;
}));

require __DIR__ . '/includes/header.php';
?>

<?php alpine_page_hero(array(
    'title' => 'Contact',
    'size'  => 'sm',
)); ?>

<section class="section">
  <div class="wrap wrap--narrow">
    <dl class="contact-list contact-list--topics">
      <?php foreach ($routes as $r): ?>
        <div>
          <dt><?= e($r['ask']) ?></dt>
          <dd>
            <a href="mailto:<?= e($r['email']) ?>"><?= e($r['email']) ?></a>
            <?php if (!empty($r['note'])): ?>
              <span class="contact-list__note"><?= e($r['note']) ?></span>
            <?php endif; ?>
          </dd>
        </div>
      <?php endforeach; ?>
    </dl>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
