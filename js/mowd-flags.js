(async () => {
  'use strict';
  const { env, clientToken } = document.currentScript.dataset;
  if (!window.OpenFeature || !window.DD_FLAGGING) return;
  const { OpenFeature } = window.OpenFeature;
  try {
    await OpenFeature.setProviderAndWait(
      new window.DD_FLAGGING.Provider({
        applicationId: '6d28454a-b3bf-4963-bf57-46f6c38a1ddd',
        clientToken,
        site: 'datadoghq.eu',
        env,
      }),
      // Identifiant anonyme, renouvelé à chaque page : aucun visiteur n'est suivi.
      { targetingKey: `anonyme-${Math.random().toString(36).slice(2)}` },
    );
  } catch (error) {
    console.warn('Datadog feature flags indisponibles :', error);
  }
  // Preuve de fonctionnement : à remplacer par un véritable usage de flag.
  const details = OpenFeature.getClient().getBooleanDetails('mowd-onboarding-test', false);
  console.log('Datadog flag mowd-onboarding-test:', details.value, `(reason: ${details.reason})`);
})();
