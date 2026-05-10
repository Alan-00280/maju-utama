export function getAccuratePosition(targetAccuracy = 50, maxWait = 8000) {
  return new Promise((resolve, reject) => {
    let bestResult = null;
    const startTime = Date.now();

    const watchId = navigator.geolocation.watchPosition(
      (position) => {
        const acc = position.coords.accuracy;

        if (!bestResult || acc < bestResult.coords.accuracy) {
          bestResult = position;
        }

        if (acc <= targetAccuracy) {
          navigator.geolocation.clearWatch(watchId);
          resolve(bestResult);
        }

        if (Date.now() - startTime >= maxWait) {
          navigator.geolocation.clearWatch(watchId);
          if (bestResult) resolve(bestResult);
          else reject(new Error("Timeout, tidak dapat posisi"));
        }
      }, // Success
      (error) => reject(error), // Error
      { enableHighAccuracy: true, maximumAge: 0, timeout: maxWait } // Option
    );
  });
}

function haversine(lat1, lng1, lat2, lng2) {
    const R = 6371000

    const PI = Math.PI;

    const dLat = (lat2 - lat1) * PI / 180;
    const dLng = (lng2 - lng1) * PI / 180;

    const a =
        Math.sin(dLat / 2) ** 2 +
        Math.cos(lat1 * PI / 180) *
        Math.cos(lat2 * PI / 180) *
        Math.sin(dLng / 2) ** 2;

    const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));

    return R * c; // in meter
}

export function isAtLocation(lat1, lng1, lat2, lng2, accr1, accr2) {
    const THRESHOLD = 150

    const dist = haversine(lat1, lng1, lat2, lng2)
    const effectiveThreshold = THRESHOLD + accr1 + accr2

    return dist <= effectiveThreshold
}


