document.addEventListener("DOMContentLoaded", function () {
    const video = document.getElementById("video");

    // Ask for camera access
    navigator.mediaDevices.getUserMedia({ video: true })
        .then(stream => {
            video.srcObject = stream;
        })
        .catch(err => {
            console.error("Camera error:", err);
        });
});

captureButton.addEventListener('click', () => {
    // Match canvas size to the display size (4:3)
    canvas.width = 400;
    canvas.height = 300;

    const context = canvas.getContext('2d');
    context.drawImage(video, 0, 0, canvas.width, canvas.height);

    const imageDataURL = canvas.toDataURL('image/png');
    capturedImage.src = imageDataURL;
    capturedImage.style.display = 'block';
    capturedImage.style.width = '400px';
    capturedImage.style.height = '300px';

    video.style.display = 'none';
    canvas.style.display = 'none';

    photoData.value = imageDataURL;
});

navigator.mediaDevices.getUserMedia({
    video: {
        aspectRatio: 4 / 3,
        width: { ideal: 640 },
        height: { ideal: 480 }
    }
})
.then((stream) => {
    video.srcObject = stream;
})
.catch((err) => {
    alert("Camera access denied.");
    console.error(err);
});


function capturePhoto() {
    const video = document.getElementById("video");
    const canvas = document.getElementById("canvas");
    const photoInput = document.getElementById("photo_data");

    const context = canvas.getContext("2d");
    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;

    context.drawImage(video, 0, 0, canvas.width, canvas.height);
    const dataURL = canvas.toDataURL("image/jpeg");
    photoInput.value = dataURL;

    alert("📸 Photo captured!");
}
