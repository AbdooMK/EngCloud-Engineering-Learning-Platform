//[ACTIVE ON SCROLL CODE]
let sections = document.querySelectorAll('.pagesection'); //storing sections
let navLinks = document.querySelectorAll(' header ul li a'); //to add .active class

window.onscroll = () => {
    let top = window.scrollY;
    let offset = herosection.offsetTop;
    let height = header.offsetHeight;
    console.log(top);

    if(window.scrollY > 0){
        header.classList.add('bg-clr');
        firstBtn.classList.add('first-btn-sticky');
        secBtn.classList.add('second-btn-sticky');
    }
    else{
        header.classList.remove('bg-clr');
        firstBtn.classList.add('first-btn-sticky');
        secBtn.classList.add('second-btn-sticky');
    }
};
function showOverlay() {
    var overlay = document.getElementById("overlay");
    overlay.style.display = "flex";
  }
  function hideOverlay() {
    var overlay = document.getElementById("overlay");
    overlay.style.display = "none";
  }