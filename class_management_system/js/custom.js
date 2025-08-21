// function getHttp(){
//     let http= new XMLHttpRequest();
//     http.onreadystatechange=function(){
//         if(http.readyState==4 && http.status==200){
//             console.log(JSON.parse(http.responseText))
//         }
//     }
//     http.open("GET","https://jsonplaceholder.typecode.com/users",ture);
//     http.send();
//     fetch("https//jsonplaceholder.typeicode.com/users").then((res)=>{
//         return res.json();
//     }).then((data)=>{
//         console.log(data);
//     }).then((err)=>{
//         console.log(err);
//     })
// }
// getHttp();
$(document).ready(function(){
    $('#hide').click(function(){
        $('p').hide();
    });
    $('#show').click(function(){
        $('p').show();
    });
    $('hs').click(function(){
        $('p').trogle(2000);
    });
    $.ajax({

    })
})