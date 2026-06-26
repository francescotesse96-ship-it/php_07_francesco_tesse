<?php

// $password = readLine("Inserisci la psw: ");


function checkLenght($string){

if (strlen($string) >= 8) {
return true;
}
echo "La password deve contenere almeno 8 caratteri \n ";
return false;
}

// $firstrule = checkLenght ($password);




function checkNumber ($string){
for ($i=0; $i < strlen($string); $i++) { 
if(is_numeric($string[$i])){
return true;
}
}  
echo "Almeno un numero \n";
return false; 
}

// $secondrule =  checkNumber ($password);


function checkUppercase ($string){
for ($i=0; $i < strlen($string); $i++) { 
if(ctype_upper($string[$i])){
return true;
}
}
echo "Manca una lettera maiuscola \n";
return false;
}

// $thirdrule = checkUppercase($password);



function checkSpecial ($string){
$special_chars = ['!' , '@' , '?' , '#' , '$' , '&'];
for ($i=0; $i < strlen($string); $i++) { 
if(in_array($string[$i] , $special_chars)){
return true;
}
}
echo "Almeno un carattere speciale \n";
return false;
}

// $fourthrule = checkLenght ($password);


function checkPassword ($string){
    $firstrule =  checkLenght($string);
    $secondrule =  checkNumber($string);
    $thirdrule  = checkUppercase($string);
    $fourthrule =  checkSpecial($string);

if(  $firstrule  && $secondrule  &&  $thirdrule  &&  $fourthrule){
echo "La password è valida \n";

}
return  $firstrule  && $secondrule  &&  $thirdrule  &&  $fourthrule;   
}


// var_dump(checkPassword($password));

do{
    $password = readLine("Scrivi la tua password: \n");
}while (!checkPassword($password));