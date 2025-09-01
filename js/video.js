const videos = document.querySelectorAll(".video");

videos.forEach(video => {
 
 video.loop = true;

 video.addEventListener("mouseenter", () => {
   video.play();
 });

 video.addEventListener("mouseleave", () => {
   video.pause();
   video.currentTime = 0;
 });
});