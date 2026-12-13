---
description: UITexture
---
```xml
<?xml version="1.0" encoding="UTF-8" ?>
<UITexture>
    <alphaTex>false</alphaTex><!-- Опционально. 
        boolean - Содержит ли текстура альфа-канал Только чтение. -->
    <binaryFile href="" /><!-- Опционально. 
        FileRef - Бинарный файл текстуры Только чтение. -->
    <binaryFile2 href="" /><!-- Опционально. 
        FileRef - Дополнительный бинарный файл текстуры Только чтение. -->
    <binaryFileSize>0</binaryFileSize><!-- Опционально. 
        number (integer) - Размер бинарного файла в байтах Только чтение. -->
    <binaryFileSize2>0</binaryFileSize2><!-- Опционально. 
        number (integer) - Размер дополнительного бинарного файла в байтах Только чтение. -->
    <height>0</height><!-- Обязательно. 
        number (integer) - Высота экспортированной текстуры, 
            приведённая к степени двух Только чтение. -->
    <mipSW>0</mipSW><!-- Опционально. 
        number (integer) - Количество MIP для SW-сэмплинга; только DXT1 Только чтение. -->
    <mipsNumber>0</mipsNumber><!-- Обязательно. 
        number (integer) - Количество MIP-уровней -->
    <realHeight>0</realHeight><!-- Обязательно. 
        number (integer) - Реальная высота экспортированной текстуры Только чтение. -->
    <realWidth>0</realWidth><!-- Обязательно. 
        number (integer) - Реальная ширина экспортированной текстуры Только чтение. -->
    <sourceFile href="" /><!-- Опционально. 
        ImageFileRef - Исходный файл текстуры Только чтение. -->
    <sourceFileCRC>0</sourceFileCRC><!-- Опционально. 
        number (integer) - Контрольная сумма исходного файла текстуры Только чтение. -->
    <type>DXT1</type><!-- Обязательно. 
        enum TextureElementType - Формат экспортированной текстуры 
        Значения: DXT1, DXT3, DXT5, RGBA. -->
    <width>0</width><!-- Обязательно. 
        number (integer) - Ширина экспортированной текстуры, 
            приведённая к степени двух Только чтение. -->
</UITexture>
```