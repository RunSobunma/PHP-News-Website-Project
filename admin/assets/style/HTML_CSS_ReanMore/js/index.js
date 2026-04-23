function isEvenNumber1(num){
    return num % 2 == 0 ;
}
console.log(isEvenNumber1(2));

const isEvenNumber2 = (num) => num % 2 == 0;
console.log(isEvenNumber2(2));

function isOddNumber1(num){
    return num % 2 != 0 ;
}
console.log(isOddNumber1(2));

const isOddNumber2 = (num) => num % 2 != 0;
console.log(isOddNumber2(2));

function isPositiveNumber1(num){
    return num > -1 ;
}
console.log(isPositiveNumber1(-1));

const isPositiveNumber2 = (num) => num > -1;
console.log(isPositiveNumber2(2));

function isNegativeNumber1(num){
    return num <= -1 ;
}
console.log(isNegativeNumber1(-1));

const isNegativeNumber2 = (num) => num <= -1;
console.log(isNegativeNumber2(2));

function isOnline1(status){
    return status ? "online" : "offline";
}
console.log(isOnline1(true));

const isOnline2 = (status) => status ? "online" : "offline";
console.log(isOnline2(false));