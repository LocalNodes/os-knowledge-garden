# A group's payment page in the group's frame: four follow-ups (all LOW)

From the two Codex reads of the frame change (module branches vfr-p39-payment-page-frame). Not fixed in that change.

1. LOW (Codex second pass, .chief-reviews/vfr-payment-frame-codex-second-pass.md): "See this payment in the group" rarely shows. While a public-record notice is set (localnodes_web3 sets one), group_treasury's PublicNoticeGate (src/EventSubscriber/PublicNoticeGate.php ~:114) sends everyone the group page lets in from the account payment page straight to the group payment page, so they reach it without the link. Fix direction, if the link should show: let the account page render for them with the same notice step. Add a full request test with the notice set.
2. LOW, visual, inherited (both Codex passes): the payment body sits on grey; screen 15 draws it in a white bordered card (canvas :81; PaymentView.php ~:188). A stylesheet change for the page phase (design-tokens gate applies).
3. LOW, visual, inherited (Codex second pass): Open Social's tall white group header with dark text vs the canvas's compact blue band with white text (socialblue group--hero--sky.html.twig :8; canvas :75). For the page phase.
4. LOW (Codex, both passes; test reach): the frame tests check block visibility paths with the path matcher and the active tab, not rendered Open Social blocks; the heading test's selector accepts any element with the class; the link test does not assert cache metadata. The site walk (lead-handoff/payment-page-frame/) is the render proof.
