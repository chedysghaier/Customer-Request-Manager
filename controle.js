function verif1(){
    tel= document.getElementById("telcl").value;
    cat= document.getElementById("cat").selectedIndex;
    desc = document.getElementById("desc").value;


    c1 = tel.length ==8
    c2 = cat!=0
    c3 = cat==4 && desc==""
  
    if (!c1){
        alert("tlf invalide")
        return false
    }
    if (!c2){
        alert("categ invalide")
        return false

    }

    if (c3){
        alert("desc invalide")
        return false

    }
     
}

function verif2(){

    tel= document.getElementById("tel").value;

    dt =  document.getElementById("dt").value;

    c1 = tel.length ==8

    dt1 = new Date() ;
    dt = new Date(dt);

    c2 = dt <dt1

    if(!c1){
        alert("tlf invalide")
        return false
    }

    if(!c2){
        alert("Date réparation doit etre Inferieur à la date système")
        return false
    }

}