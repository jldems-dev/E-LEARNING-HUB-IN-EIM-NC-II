<style>

#quizmain {
  font-family: "Segoe UI",Arial,sans-serif;
  width:100%;
}
#question{

  font-size:100px;
  color: red;

}
#quizform {
  margin-top:40px;  
}
#answerbuttoncontainer {
  position:relative;
  padding:20px 0;
}
.answerbutton {
  
  padding:12px 30px !important;
  font-size:17px;
  border-radius: 5px;
  color:black;
}
.title{
  font-family: "Segoe UI",Arial,sans-serif;
  text-align: center;
}
.linktotutdiv {
  color:#555;
  background-color: #FFF4A3;
}
.linktotutdiv a {
  color:#555;
}
.linktotutdiv a:hover,.linktotutdiv a:active {
  color: black;
}
.radiocontainer {
  background-color:#E7E9EB;
  display: block;
  position: relative;
  padding:10px 10px 10px 50px;
  margin-bottom: 1px;
  cursor: pointer;
  font-size: 18px;
  -webkit-user-select: none;
  -moz-user-select: none;
  -ms-user-select: none;
  user-select: none;
  word-wrap: break-word;
}

.radiocontainer input {
  position: absolute;
  opacity: 0;
  cursor: pointer;
}
.checkmark {
  position: absolute;
  top: 15px;
  left: 15px;
  height: 19px;
  width: 19px;
  background-color: #fff;
  border-radius: 50%;
}
.checkedlabel {
  background-color:#ddd;
}
.radiocontainer:hover input ~ .checkmark {

}
.radiocontainer:hover {
  background-color: #ddd;
}

.radiocontainer input:checked ~ .checkmark {
  background-color: #2196F3;
}
.checkmark:after {
  content: "";
  position: absolute;
  display: none;
}
.radiocontainer input:checked ~ .checkmark:after {
  display: block;
}
.radiocontainer .checkmark:after {
 	top: 6px;
	left: 6px;
	width: 7px;
	height: 7px;
	border-radius: 50%;
	background: white;
}
@media screen and (max-width:600px) {
  .quizresultbtn {
    display:block;
    width:100%;
  }
}
</style>