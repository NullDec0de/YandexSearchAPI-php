<?php

namespace YandexSearchAPI;

/**
 * Перечисление типов поиска
 */
enum SearchType: string
{
    case RUSSIAN = "SEARCH_TYPE_RU";
    case TURKISH = "SEARCH_TYPE_TR";
    case INTERNATIONAL = "SEARCH_TYPE_COM";
}

/**
 * Перечисление форматов ответов
 */
enum ResponseFormat: string
{
    case XML = "FORMAT_XML";
    case HTML = "FORMAT_HTML";
}

/**
 * Перечисление регионов
 * 
 * Если недостаточно, то скачать все регионы в word формате можно по ссылке: https://xmlriver.com/blog/Yandex_regions.docx
 */
enum Region: string
{
    // Страны
    case RUSSIA = "225";
    case UKRAINE = "187";
    case BELARUS = "149";
    case KAZAKHSTAN = "159";
    case TATARSTAN = "11119";
    case CHELNY = "236";
    case NIZHNEKAMSK = "11127";
    case ALMETEVSK = "11121";
    case ARKHANGELSK = "20";
    case ASTRAKHAN = "37";
    case BARNAUL = "197";
    case BELGOROD = "4";
    case BLAGOVESHCHENSK = "77";
    case BRYANSK = "191";
    case VELIKY_NOVGOROD = "24";
    case VLADIVOSTOK = "75";
    case VLADIKAVKAZ = "33";
    case VLADIMIR = "192";
    case VOLGOGRAD = "38";
    case VOLOGDA = "21";
    case VORONEZH = "193";
    case GROZNY = "1106";
    case EKATERINBURG = "54";
    case IVANOVO = "5";
    case IRKUTSK = "63";
    case YOSHKAR_OLA = "41";
    case KAZAN = "43";
    case KALININGRAD = "22";
    case KEMEROVO = "64";
    case KOSTROMA = "7";
    case KRASNODAR = "35";
    case KRASNOYARSK = "62";
    case KURGAN = "53";
    case KURSK = "8";
    case LIPETSK = "9";
    case MAKHACHKALA = "28";
    case MOSCOW_AND_MOSCOW_REGION = "1";
    case MOSCOW = "213";  // у москвы много подрегионов.
    case MURMANSK = "23";
    case NALCHIK = "30";
    case NAZRAN = "1092";
    case NIZHNY_NOVGOROD = "47";
    case NOVOSIBIRSK = "65";
    case OMSK = "66";
    case ORYOL = "10";
    case ORENBURG = "48";
    case PENZA = "49";
    case PERM = "50";
    case PSKOV = "25";
    case ROSTOV_ON_DON = "39";
    case RYAZAN = "11";
    case SAMARA = "51";
    case SAINT_PETERSBURG = "2";
    case SARANSK = "42";
    case SMOLENSK = "12";
    case SOCHI = "239";
    case STAVROPOL = "36";
    case SURGUT = "973";
    case TAMBOV = "13";
    case TVER = "14";
    case TOMSK = "67";
    case TULA = "15";
    case ULYANOVSK = "195";
    case UFA = "172";
    case KHABAROVSK = "76";
    case CHEBOKSARY = "45";
    case CHELYABINSK = "56";
    case CHERKESSK = "1104";
    case YAROSLAVL = "16";
}
