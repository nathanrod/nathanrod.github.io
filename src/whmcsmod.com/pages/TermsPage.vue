<script setup>
import { useSeo } from '@/composables/useSeo.js'
import LegalPageLayout from '@/components/LegalPageLayout.vue'

useSeo({
  title:       'Terms of Service',
  description: 'Read the WHMCSMod terms of service and conditions of use.',
  path:        '/terms',
  noindex:     true
})
</script>

<template>
  <LegalPageLayout
    title="Terms of Service"
    subtitle="Please read these terms carefully before using WHMCSMod products and services."
    last-updated="5 June 2018"
  >

    <h2>1. Licences</h2>
    <p>This website contains images, information and other contents that constitute intellectual and/or industrial property of whmcsmod and/or its users. According to these service conditions, a user can publish his/her contents on whmcsmod and check the contents published by other users of this website. However, for our own protection as well as for the protection of the rest of the users of whmcsmod, no one can: (i) copy this website or any part thereof in any way or in any place; (ii) redistribute or, in other words, divulge information obtained from this website to third parties, whether on a website or otherwise. No one can sell, modify or create pieces of work derived from the available contents on our website, nor change or eliminate the copyright, or any other element that identifies where they come from. whmcsmod reserves all rights that it could legally hold over the aforementioned contents, even those not explicitly established in this paragraph. By publishing any information on this website, the user grants whmcsmod an irrevocable, universal and free license to use, copy, modify, distribute, publicly show, and implement on this website services arising from the use of that information and sub-license that information to third parties so that they can carry out operational and/or maintenance works.</p>
    <p>The whmcsmod user is free to modify or eliminate at any time the information that he/she has published on this website.</p>

    <h2>2. Rights</h2>
    <p>The user is committed to abide by the law and regulations in force. The user can publish a piece of information as long as he/she has all the legal rights to make it public.</p>

    <h2>3. Operational Policy</h2>
    <p>With the sole purpose of offering an excellent service to its users, whmcsmod will establish some conditions regarding the use of its website. These conditions refer, for example, to the length of the message, the duration of the ad, the inclusion of images, in general, to the user interaction with the website. It is the responsibility of the user to keep any information that he/she sends to whmcsmod. whmcsmod will not be held responsible if, under determined circumstances, the information supplied by the users is deleted or if an error occurs during the storage process of that information.</p>

    <h2>4. Refund Policy</h2>

    <h3>Where Refunds Apply</h3>
    <ul>
      <li>Monthly orders with no setup/install service addon within the first 7 days of purchase</li>
      <li>Payments done with cryptocoins will be refunded as credits in the client account</li>
    </ul>

    <h3>Where Refunds Do Not Apply</h3>
    <ul>
      <li>Yearly orders (unless there's only one billing cycle)</li>
      <li>Special offers or services with discount</li>
      <li>Orders with setup/install service addon</li>
      <li>Clients with a previous refund request</li>
      <li>Clients that already ordered the same service in the past</li>
    </ul>

    <h3>Custom Software Development</h3>
    <p>If our custom software development services do not meet your expectations, you are able to get a full or partial refund dependent on the development progress status before the development is finished:</p>
    <ul>
      <li>100% refund when the development has not started yet</li>
      <li>50% refund when the development has been started but is finished at 50% or less of total development</li>
      <li>25% refund when the development has been started but is finished at 75% or less of total development</li>
    </ul>
    <p>If the development is completed, no refunds are available.</p>

    <h2>How to Request a Refund</h2>
    <p>You can request a refund or get other assistance with your purchases at <a href="https://cp.whmcsmod.com/contact.php">https://cp.whmcsmod.com/contact.php</a>.</p>

  </LegalPageLayout>
</template>
