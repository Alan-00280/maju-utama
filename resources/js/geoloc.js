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
