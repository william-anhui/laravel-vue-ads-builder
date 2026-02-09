(function () {
  const baseUrl = @json($baseUrl);
  const adCode = @json($ad->code);

  const track = (type) => {
    try {
      navigator.sendBeacon(
        `${baseUrl}/api/ads/${adCode}/track`,
        new Blob([JSON.stringify({ type })], { type: "application/json" })
      );
    } catch (error) {
      fetch(`${baseUrl}/api/ads/${adCode}/track`, {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ type }),
        keepalive: true,
      });
    }
  };

  const bindClick = () => {
    const image = document.getElementById("ad-image");
    if (image) {
      image.addEventListener("click", () => track("click"));
    }

    const cta = document.querySelector(".ad-cta");
    if (cta) {
      cta.addEventListener("click", () => track("click"));
    }
  };

  const onReady = () => {
    track("impression");
    bindClick();
  };

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", onReady);
  } else {
    onReady();
  }
})();