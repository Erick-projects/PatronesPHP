# Patrones de Diseño en PHP

Este proyecto contiene **4 ejercicios prácticos de patrones de diseño**, desarrollados en **PHP** utilizando **programación orientada a objetos (POO)**

## Funcionalidades

- Crear personajes según el nivel del juego (Factory).
- Adaptar archivos de versiones anteriores para compatibilidad (Adapter).
- Añadir armas a personajes dinámicamente (Decorator).
- Mostrar mensajes en distintos formatos: consola, JSON o archivo TXT (Strategy).

## Clases principales

- `PersonajeFactory`: crea personajes según el nivel del juego.
- `Esqueleto` y `Zombi`: personajes con lógica propia de ataque y velocidad.
- `ArchivoAdapter`: permite que Windows 10 abra archivos de versiones anteriores.
- `ArmaDecorator`, `Espada`, `VaritaMagica`: añade armas a personajes.
- `IOutputStrategy`, `Mensaje`, `Consola`, `JSONOutput`, `TXTOutput`: muestran mensajes en distintos formatos.

## Tecnologías

- PHP
- HTML y CSS
- Programación Orientada a Objetos (POO)
- Patrones de diseño: Factory, Adapter, Decorator, Strategy
