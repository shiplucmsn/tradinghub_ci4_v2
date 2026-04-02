var output = document.getElementById("demo");
var slider = document.getElementById("myRange").oninput = function(){
    var value = (this.value-this.min)/(this.max-this.min)*100
    this.style.background = 'linear-gradient(to right,  #ff2a5f 0%, #ff2a5f ' + value + '%, #028ccc ' + value + '%, #028ccc 100%)' 
    output.innerHTML = this.value;
}

var output_second = document.getElementById("demo_second");
var slider_second = document.getElementById("myRange_second").oninput = function(){
    var value_second = (this.value-this.min)/(this.max-this.min)*100
    this.style.background = 'linear-gradient(to right,  #ff2a5f 0%, #ff2a5f ' + value_second + '%, #028ccc ' + value_second + '%, #028ccc 100%)' 
    output_second.innerHTML = this.value;
}

