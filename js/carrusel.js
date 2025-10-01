let imagenes = [
    {
        "url": "../img/bienes_muebles.jpg",
        "nombre": "Usucapion",
        "descripcion": "La usucapión es el modo de adquirir la propiedad de los bienes por el transcurso del tiempo, mediante la posesión continuada a titulo de dueño; en contraposición a la prescripción liberatoria o extintiva que es un modo de liberarse del cumplimiento de una obligación."

    },
    {
        "url": "../img/contratos.jpg",
        "nombre": "Emplazamiento",
        "descripcion": "El emplazamiento es el mecanismo a través del cual se le notifica a las partes demandadas de que hay un proceso en su contra. La parte demandada tiene derecho a un debido proceso de ley. Por esto, es importante que conozca que hay un proceso legal en su contra."

    },
    {
        "url": "../img/ejecutivo.jpg",
        "nombre": "Procesos Ejecutivos",
        "descripcion": "El proceso ejecutivo es un proceso donde se demandan ejecutivamente los actos, documentos o sentencias de condenan que tutelan un derecho y que estos a la vez poseen obligaciones y efectos ejecutivos de dar, hacer, no hacer y tolerar."

    },
]


let atras = document.getElementById('atras');
let adelante = document.getElementById('adelante');
let imagen = document.getElementById('img');
let puntos = document.getElementById('puntos');
let texto = document.getElementById('texto')
let actual = 0
posicionCarrusel()

atras.addEventListener('click', function(){
    actual -=1

    if (actual == -1){
        actual = imagenes.length - 1
    }

    imagen.innerHTML = ` <img class="img" src="${imagenes[actual].url}" alt="logo pagina" loading="lazy"></img>`
    texto.innerHTML = `
    <h3>${imagenes[actual].nombre}</h3>
    <p>${imagenes[actual].descripcion}</p>
    `
    posicionCarrusel()
})  
adelante.addEventListener('click', function(){
    actual +=1

    if (actual == imagenes.length){
        actual = 0
    }

    imagen.innerHTML = ` <img class="img" src="${imagenes[actual].url}" alt="logo pagina" loading="lazy"></img>`
    texto.innerHTML = `
    <h3>${imagenes[actual].nombre}</h3>
    <p>${imagenes[actual].descripcion}</p>
    `
    posicionCarrusel()
})  

function posicionCarrusel() {
    puntos.innerHTML = ""
    for (var i = 0; i <imagenes.length; i++){
        if(i == actual){
            puntos.innerHTML += '<p class="bold">.<p>'
        }
        else{
            puntos.innerHTML += '<p>.<p>'
        }
    } 
}