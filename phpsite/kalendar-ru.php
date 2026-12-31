<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" 
"http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">
<html>
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
   <!-- <link rel="stylesheet" type="text/css" 
             href="../css/general.css" /> 
   --> 
   <link rel="stylesheet" type="text/css" href="navigation.css" /> 
   <link rel="stylesheet" type="text/css" href="bgkalendar.css" /> 
   <title>Болгарский календарь</title>
   <style>
   @font-face {
     font-family: animals;
     src: url(fonts/animals.ttf);
   }
   </style>
</head>
<body class="calendarbody">
<?php include('navigation.php');?>
<p>
<ul>
  <li><a href="#nachalo">Начало</a></li>
  <li><a href="#godina">Структура года</a></li>
  <li><a href="#cikli">Циклы коррекции календаря</a></li>
  <ul>
     <li><a href="#4g">Четырёхлетний период</a></li>
     <li><a href="#12g">Двенадцатилетний период</a></li>
     <li><a href="#60g">Шестидесятилетний период (звёздный день)</a></li>
     <li><a href="#420g">Четыреста двадцать лет (звёздная неделя)</a></li>
     <li><a href="#1680g">Звёздный месяц</a></li>
     <li><a href="#20160g">Звёздный год</a></li>
     <li><a href="#80640g">Период из четырёх звёздных лет</a></li>
     <li><a href="#10080000g">Звёздная эпоха</a></li>
  </ul>
</ul>
Болгарский календарь — это календарь древних болгар, 
реконструированный на основании письменных исторических источников 
(«<a href="iztochnici.php#imennik?lang=<?php tr('bg', 'en', 'de', 'ru');?>">Именник болгарских правителей</a>»), 
а также народных преданий и легенд. <br/>
Существуют исследования различных учёных, выводы которых порой существенно различаются.
</p>

<h3><a name="nachalo">Начало</a></h3>
Разные исследователи предлагают разные даты начала календаря. 
В нашей календарной модели в качестве начала календаря принята дата 
зимнего солнцестояния (21<sup>-го</sup> декабря) 5506 года до Рождества Христова. 
Другими словами, можно считать, что первый год болгарского летоисчисления 
практически полностью совпадает с 5505 годом до Рождества Христова по григорианскому календарю.<br/>
<br/>
<table>
   <tr>
        <td class="calendartable" bgcolor="lightgray">...</td>
           <td class="calendartable" bgcolor="lightgray">15</td>
           <td class="calendartable" bgcolor="lightgray">16</td>
           <td class="calendartable" bgcolor="lightgray">17</td>
           <td class="calendartable" bgcolor="lightgray">18</td>
           <td class="calendartable" bgcolor="lightgray">19</td>
           <td class="calendartable" bgcolor="lightgray">20</td>
           <td class="calendartable" bgcolor="lightgray">21</td>
           <td class="calendartable" bgcolor="lightgray">22</td>
           <td class="calendartable" bgcolor="lightgray">23</td>
           <td class="calendartable" bgcolor="lightgray">24</td>
           <td class="calendartable" bgcolor="lightgray">25</td>
           <td class="calendartable" bgcolor="lightgray">26</td>
           <td class="calendartable" bgcolor="lightgray">27</td>
           <td class="calendartable" bgcolor="lightgray">28</td>
           <td class="calendartable" bgcolor="lightgray">29</td>
           <td class="calendartable" bgcolor="lightgray">30</td>
           <td class="calendartable" bgcolor="lightgray">31</td>
           
          <td class="calendartable" bgcolor="lightblue">1</td>
          <td class="calendartable" bgcolor="lightblue">2</td>
          <td class="calendartable" bgcolor="lightblue">3</td>
          <td class="calendartable" bgcolor="lightblue">4</td>
          <td class="calendartable" bgcolor="lightblue">5</td>
          <td class="calendartable" bgcolor="lightblue">6</td>
          <td class="calendartable" bgcolor="lightblue">7</td>
          <td class="calendartable" bgcolor="lightblue">8</td>
          <td class="calendartable" bgcolor="lightblue">9</td>
          <td class="calendartable" bgcolor="lightblue">10</td>
          <td class="calendartable" bgcolor="lightblue">11</td>
          <td class="calendartable" bgcolor="lightblue">12</td>
          <td class="calendartable" bgcolor="lightblue">13</td>
          <td class="calendartable" bgcolor="lightblue">14</td>
          <td class="calendartable" bgcolor="lightblue">15</td>
          <td class="calendartable" bgcolor="lightblue">16</td>
          <td class="calendartable" bgcolor="lightblue">17</td>
          <td class="calendartable" bgcolor="lightblue">...</td>
   </tr>
   <tr>
        <td class="calendartable"  colspan="18" align="right" 
            bgcolor="lightgray">Декабрь 5506<sup>-го</sup> года 
            до Рождества Христова
        </td>
        <td class="calendartable" bgcolor="lightblue" 
      colspan="18">
      Январь 5505<sup>-го</sup> года до Рождества Христова
  </td>
   </tr>
   <tr>
        <td colspan="7">&nbsp;</td>
        <td colspan="29"class="calendartdleftseparator">&nbsp;</td>
   </tr>
   <tr>
        <td colspan="7">&nbsp;</td>
        <td class="calendartable" bgcolor="yellow">1</td>
        <td class="calendartable" bgcolor="yellow">2</td>
        <td class="calendartable" bgcolor="yellow">3</td>
        <td class="calendartable" bgcolor="yellow">4</td>
        <td class="calendartable" bgcolor="yellow">5</td>
        <td class="calendartable" bgcolor="yellow">6</td>
        <td class="calendartable" bgcolor="yellow">7</td>
        <td class="calendartable" bgcolor="yellow">8</td>
        <td class="calendartable" bgcolor="yellow">9</td>
        <td class="calendartable" bgcolor="yellow">10</td>
        <td class="calendartable" bgcolor="yellow">11</td>
        
       <td class="calendartable" bgcolor="yellow">12</td>
       <td class="calendartable" bgcolor="yellow">13</td>
       <td class="calendartable" bgcolor="yellow">14</td>
       <td class="calendartable" bgcolor="yellow">15</td>
       <td class="calendartable" bgcolor="yellow">16</td>
       <td class="calendartable" bgcolor="yellow">17</td>
       <td class="calendartable" bgcolor="yellow">18</td>
       <td class="calendartable" bgcolor="yellow">19</td>
       <td class="calendartable" bgcolor="yellow">20</td>
       <td class="calendartable" bgcolor="yellow">21</td>
       <td class="calendartable" bgcolor="yellow">22</td>
       <td class="calendartable" bgcolor="yellow">23</td>
       <td class="calendartable" bgcolor="yellow">24</td>
       <td class="calendartable" bgcolor="yellow">25</td>
       <td class="calendartable" bgcolor="yellow">26</td>
       <td class="calendartable" bgcolor="yellow">27</td>
       <td class="calendartable" bgcolor="yellow">28</td>
       <td class="calendartable" bgcolor="yellow">...</td>
   </tr>
   <tr>
       <td colspan="7">&nbsp;</td>
       <td class="calendartable" bgcolor="yellow" 
           colspan="29">
     Первый месяц 1<sup>-го</sup> года болгарского 
     летоисчисления.
       </td>
   </tr>
   <tr>
        <td colspan="7">&nbsp;</td>
        <td colspan="29"class="calendartdleftseparator">&nbsp;</td>
   </tr>
   <tr>
        <td colspan="7">&nbsp;</td>
        <td colspan="29"class="calendartdleftseparator">
      <font color="darkblue">
      Зимнее солнцестояние (самый короткий день, самая длинная ночь).
      </font>
  </td>
   </tr>
</table>
<br/>
При расчётах и сопоставлении с григорианским и/или юлианским календарём 
следует учитывать, что в обоих календарях не существует нулевого года, 
то есть за 1<sup>-м</sup> годом до Рождества Христова непосредственно 
следует 1<sup>-ый</sup> год от Рождества Христова.<br/>
<br/>
<table>
   <tr>
        <td class="calendartable" bgcolor="lightgray">...</td>
        <td class="calendartable" bgcolor="lightgray">15</td>
        <td class="calendartable" bgcolor="lightgray">16</td>
        <td class="calendartable" bgcolor="lightgray">17</td>
        <td class="calendartable" bgcolor="lightgray">18</td>
        <td class="calendartable" bgcolor="lightgray">19</td>
        <td class="calendartable" bgcolor="lightgray">20</td>
        <td class="calendartable" bgcolor="lightgray">21</td>
        <td class="calendartable" bgcolor="lightgray">22</td>
        <td class="calendartable" bgcolor="lightgray">23</td>
        <td class="calendartable" bgcolor="lightgray">24</td>
        <td class="calendartable" bgcolor="lightgray">25</td>
        <td class="calendartable" bgcolor="lightgray">26</td>
        <td class="calendartable" bgcolor="lightgray">27</td>
        <td class="calendartable" bgcolor="lightgray">28</td>
        <td class="calendartable" bgcolor="lightgray">29</td>
        <td class="calendartable" bgcolor="lightgray">30</td>
        <td class="calendartable" bgcolor="lightgray">31</td>
           
        <td class="calendartable" bgcolor="lightblue">&nbsp;1</td>
        <td class="calendartable" bgcolor="lightblue">&nbsp;2</td>
        <td class="calendartable" bgcolor="lightblue">&nbsp;3</td>
        <td class="calendartable" bgcolor="lightblue">&nbsp;4</td>
        <td class="calendartable" bgcolor="lightblue">&nbsp;5</td>
        <td class="calendartable" bgcolor="lightblue">&nbsp;6</td>
        <td class="calendartable" bgcolor="lightblue">&nbsp;7</td>
        <td class="calendartable" bgcolor="lightblue">&nbsp;8</td>
        <td class="calendartable" bgcolor="lightblue">&nbsp;9</td>
        <td class="calendartable" bgcolor="lightblue">10</td>
        <td class="calendartable" bgcolor="lightblue">11</td>
        <td class="calendartable" bgcolor="lightblue">12</td>
        <td class="calendartable" bgcolor="lightblue">13</td>
        <td class="calendartable" bgcolor="lightblue">14</td>
        <td class="calendartable" bgcolor="lightblue">15</td>
        <td class="calendartable" bgcolor="lightblue">16</td>
        <td class="calendartable" bgcolor="lightblue">17</td>
        <td class="calendartable" bgcolor="lightblue">...</td>
   </tr>
   <tr>
        <td class="calendartable" class="calendartable" 
      colspan="18" align="right" bgcolor="lightgray">
      Декабрь 1<sup>-го</sup> года до Рождества Христова.
  </td>
        <td class="calendartable" bgcolor="lightblue" colspan="18">Январь 1<sup>-го</sup> года от Рождества Христова.</td>

   </tr>
</table>
<br/>

<h3><a name="godina">Структура года</a></h3>
Согласно исследованиям, год делился на 12 месяцев и один или два (в високосный год) 
дополнительных дня, которые находились за пределами месяцев. 
Месяцы были сгруппированы в кварталы по три месяца. В каждом квартале первый месяц насчитывал 31 день, 
а два остальных — по 30 дней <a href="#poyasnenie1">*</a>. 

Таким образом, каждый квартал состоял из 91 дня, а все четыре квартала вместе — из 364 дней. 
В конце года (а по мнению некоторых исследователей — в его начале) 
добавлялся один дополнительный день, который находился за пределами месяцев и назывался Ени.

Аналогом дня Ени является современный Игнажден, называемый также Еднажден.

С учётом дня Ени продолжительность года составляла 365 дней.<br/>

Подобно юлианскому и григорианскому календарям, один раз в четыре года по определённым 
правилам добавлялся високосный день. Как и день Ени, високосный день находился за пределами месяцев и 
вставлялся после окончания шестого месяца и перед началом седьмого. Високосный день назывался Бехти.

Аналогом дня Бехти является современный Еньовден.<br/>
<br/>

В нашей модели мы условно изображаем день Бехти как последний, 31<sup>-ый</sup> день шестого месяца, 
но только в високосный год, а день Ени — как последний, 31<sup>-ый</sup> день двенадцатого месяца.
<br/>
<br/>

<table border="0" style="margin: 10px; border: 10px;">
   <tr>
       <td class="calendartable" style="vertical-align: bottom;" rowspan="2">
        <div class="calendarvertical yearperiod bottomspace">Первое полугодие</div>
       </td>
       <td class="calendartable" style="vertical-align: bottom;">
        <div class="calendarvertical yearperiod bottomspace">Первый квартал</div>
       </td>
       <td>
           <table class="calendartable">
         <tr class="calendartable">
             <td class="calendartable" colspan="7" style="text-align: center;">Первый месяц</td>
         </tr>
         <tr class="calendartable">
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">1<sup>-ый</sup></div></td>
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">2<sup>-ой</sup></div></td>
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">3<sup>-ий</sup></div></td>
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">4<sup>-ый</sup></div></td>
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">5<sup>-ый</sup></div></td>
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">6<sup>-ой</sup></div></td>
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">7<sup>-ой</sup></div></td>
         </tr>
         <tr class="calendartable">
             <td class="calendartable">1</td>
             <td class="calendartable">2</td>
             <td class="calendartable">3</td>
             <td class="calendartable">4</td>
             <td class="calendartable">5</td>
             <td class="calendartable">6</td>
             <td class="calendartable">7</td>
         </tr>
         <tr class="calendartable">
             <td class="calendartable">8</td>
             <td class="calendartable">9</td>
             <td class="calendartable">10</td>
             <td class="calendartable">11</td>
             <td class="calendartable">12</td>
             <td class="calendartable">13</td>
             <td class="calendartable">14</td>
         </tr>
         <tr class="calendartable">
             <td class="calendartable">15</td>
             <td class="calendartable">16</td>
             <td class="calendartable">17</td>
             <td class="calendartable">18</td>
             <td class="calendartable">19</td>
             <td class="calendartable">20</td>
             <td class="calendartable">21</td>
         </tr>
         <tr class="calendartable">
             <td class="calendartable">22</td>
             <td class="calendartable">23</td>
             <td class="calendartable">24</td>
             <td class="calendartable">25</td>
             <td class="calendartable">26</td>
             <td class="calendartable">27</td>
             <td class="calendartable">28</td>
         </tr>
         <tr class="calendartable">
             <td class="calendartable">29</td>
             <td class="calendartable">30</td>
             <td class="calendartable">31</td>
             <td class="calendartable"></td>
             <td class="calendartable"></td>
             <td class="calendartable"></td>
             <td class="calendartable"></td>
         </tr>
     </table>
       </td>
       <td>
           <table class="calendartable">
         <tr class="calendartable">
             <td class="calendartable" colspan="7" style="text-align: center;">Второй месяц</td>
         </tr>
         <tr class="calendartable">
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">1<sup>-ый</sup></div></td>
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">2<sup>-ой</sup></div></td>
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">3<sup>-ий</sup></div></td>
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">4<sup>-ый</sup></div></td>
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">5<sup>-ый</sup></div></td>
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">6<sup>-ой</sup></div></td>
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">7<sup>-ой</sup></div></td>
         </tr>
         <tr class="calendartable">
             <td class="calendartable"></td>
             <td class="calendartable"></td>
             <td class="calendartable"></td>
             <td class="calendartable">1</td>
             <td class="calendartable">2</td>
             <td class="calendartable">3</td>
             <td class="calendartable">4</td>
         </tr>
         <tr class="calendartable">
             <td class="calendartable">5</td>
             <td class="calendartable">6</td>
             <td class="calendartable">7</td>
             <td class="calendartable">8</td>
             <td class="calendartable">9</td>
             <td class="calendartable">10</td>
             <td class="calendartable">11</td>
         </tr>
         <tr class="calendartable">
             <td class="calendartable">12</td>
             <td class="calendartable">13</td>
             <td class="calendartable">14</td>
             <td class="calendartable">15</td>
             <td class="calendartable">16</td>
             <td class="calendartable">17</td>
             <td class="calendartable">18</td>
         </tr>
         <tr class="calendartable">
             <td class="calendartable">19</td>
             <td class="calendartable">20</td>
             <td class="calendartable">21</td>
             <td class="calendartable">22</td>
             <td class="calendartable">23</td>
             <td class="calendartable">24</td>
             <td class="calendartable">25</td>
         </tr>
         <tr class="calendartable">
             <td class="calendartable">26</td>
             <td class="calendartable">27</td>
             <td class="calendartable">28</td>
             <td class="calendartable">29</td>
             <td class="calendartable">30</td>
             <td class="calendartable"></td>
             <td class="calendartable"></td>
         </tr>
     </table>
       </td>
       <td>
           <table class="calendartable">
         <tr class="calendartable">
             <td class="calendartable" colspan="7" style="text-align: center;">Третий месяц</td>
         </tr>
         <tr class="calendartable">
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">1<sup>-ый</sup></div></td>
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">2<sup>-ой</sup></div></td>
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">3<sup>-ий</sup></div></td>
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">4<sup>-ый</sup></div></td>
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">5<sup>-ый</sup></div></td>
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">6<sup>-ой</sup></div></td>
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">7<sup>-ой</sup></div></td>
         </tr>
         <tr class="calendartable">
             <td class="calendartable"></td>
             <td class="calendartable"></td>
             <td class="calendartable"></td>
             <td class="calendartable"></td>
             <td class="calendartable"></td>
             <td class="calendartable">1</td>
             <td class="calendartable">2</td>
         </tr>
         <tr class="calendartable">
             <td class="calendartable">3</td>
             <td class="calendartable">4</td>
             <td class="calendartable">5</td>
             <td class="calendartable">6</td>
             <td class="calendartable">7</td>
             <td class="calendartable">8</td>
             <td class="calendartable">9</td>
         </tr>
         <tr class="calendartable">
             <td class="calendartable">10</td>
             <td class="calendartable">11</td>
             <td class="calendartable">12</td>
             <td class="calendartable">13</td>
             <td class="calendartable">14</td>
             <td class="calendartable">15</td>
             <td class="calendartable">16</td>
         </tr>
         <tr class="calendartable">
             <td class="calendartable">17</td>
             <td class="calendartable">18</td>
             <td class="calendartable">19</td>
             <td class="calendartable">20</td>
             <td class="calendartable">21</td>
             <td class="calendartable">22</td>
             <td class="calendartable">23</td>
         </tr>
         <tr class="calendartable">
             <td class="calendartable">24</td>
             <td class="calendartable">25</td>
             <td class="calendartable">26</td>
             <td class="calendartable">27</td>
             <td class="calendartable">28</td>
             <td class="calendartable">29</td>
             <td class="calendartable">30</td>
         </tr>
     </table>
       </td>
   </tr>
   <tr>
       <td class="calendartable" style="vertical-align: bottom;">
        <div class="calendarvertical yearperiod bottomspace">Второй квартал</div>
       </td>
       <td style="vertical-align: top;">
           <table class="calendartable">
         <tr class="calendartable">
             <td class="calendartable" colspan="7" style="text-align: center;">Четвёртый месяц</td>
         </tr>
         <tr class="calendartable">
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">1<sup>-ый</sup></div></td>
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">2<sup>-ой</sup></div></td>
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">3<sup>-ий</sup></div></td>
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">4<sup>-ый</sup></div></td>
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">5<sup>-ый</sup></div></td>
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">6<sup>-ой</sup></div></td>
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">7<sup>-ой</sup></div></td>
         </tr>
         <tr class="calendartable">
             <td class="calendartable">1</td>
             <td class="calendartable">2</td>
             <td class="calendartable">3</td>
             <td class="calendartable">4</td>
             <td class="calendartable">5</td>
             <td class="calendartable">6</td>
             <td class="calendartable">7</td>
         </tr>
         <tr class="calendartable">
             <td class="calendartable">8</td>
             <td class="calendartable">9</td>
             <td class="calendartable">10</td>
             <td class="calendartable">11</td>
             <td class="calendartable">12</td>
             <td class="calendartable">13</td>
             <td class="calendartable">14</td>
         </tr>
         <tr class="calendartable">
             <td class="calendartable">15</td>
             <td class="calendartable">16</td>
             <td class="calendartable">17</td>
             <td class="calendartable">18</td>
             <td class="calendartable">19</td>
             <td class="calendartable">20</td>
             <td class="calendartable">21</td>
         </tr>
         <tr class="calendartable">
             <td class="calendartable">22</td>
             <td class="calendartable">23</td>
             <td class="calendartable">24</td>
             <td class="calendartable">25</td>
             <td class="calendartable">26</td>
             <td class="calendartable">27</td>
             <td class="calendartable">28</td>
         </tr>
         <tr class="calendartable">
             <td class="calendartable">29</td>
             <td class="calendartable">30</td>
             <td class="calendartable">31</td>
             <td class="calendartable"></td>
             <td class="calendartable"></td>
             <td class="calendartable"></td>
             <td class="calendartable"></td>
         </tr>
     </table>
       </td>
       <td style="vertical-align: top;">
           <table class="calendartable">
         <tr class="calendartable">
             <td class="calendartable" colspan="7" style="text-align: center;">Пятый месяц</td>
         </tr>
         <tr class="calendartable">
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">1<sup>-ый</sup></div></td>
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">2<sup>-ой</sup></div></td>
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">3<sup>-ий</sup></div></td>
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">4<sup>-ый</sup></div></td>
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">5<sup>-ый</sup></div></td>
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">6<sup>-ой</sup></div></td>
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">7<sup>-ой</sup></div></td>
         </tr>
         <tr class="calendartable">
             <td class="calendartable"></td>
             <td class="calendartable"></td>
             <td class="calendartable"></td>
             <td class="calendartable">1</td>
             <td class="calendartable">2</td>
             <td class="calendartable">3</td>
             <td class="calendartable">4</td>
         </tr>
         <tr class="calendartable">
             <td class="calendartable">5</td>
             <td class="calendartable">6</td>
             <td class="calendartable">7</td>
             <td class="calendartable">8</td>
             <td class="calendartable">9</td>
             <td class="calendartable">10</td>
             <td class="calendartable">11</td>
         </tr>
         <tr class="calendartable">
             <td class="calendartable">12</td>
             <td class="calendartable">13</td>
             <td class="calendartable">14</td>
             <td class="calendartable">15</td>
             <td class="calendartable">16</td>
             <td class="calendartable">17</td>
             <td class="calendartable">18</td>
         </tr>
         <tr class="calendartable">
             <td class="calendartable">19</td>
             <td class="calendartable">20</td>
             <td class="calendartable">21</td>
             <td class="calendartable">22</td>
             <td class="calendartable">23</td>
             <td class="calendartable">24</td>
             <td class="calendartable">25</td>
         </tr>
         <tr class="calendartable">
             <td class="calendartable">26</td>
             <td class="calendartable">27</td>
             <td class="calendartable">28</td>
             <td class="calendartable">29</td>
             <td class="calendartable">30</td>
             <td class="calendartable"></td>
             <td class="calendartable"></td>
         </tr>
     </table>
       </td>
       <td style="vertical-align: top;">
           <table class="calendartable">
         <tr class="calendartable">
             <td class="calendartable" colspan="7" style="text-align: center;">Шестой месяц</td>
         </tr>
         <tr class="calendartable">
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">1<sup>-ый</sup></div></td>
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">2<sup>-ой</sup></div></td>
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">3<sup>-ий</sup></div></td>
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">4<sup>-ый</sup></div></td>
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">5<sup>-ый</sup></div></td>
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">6<sup>-ой</sup></div></td>
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">7<sup>-ой</sup></div></td>
         </tr>
         <tr class="calendartable">
             <td class="calendartable"></td>
             <td class="calendartable"></td>
             <td class="calendartable"></td>
             <td class="calendartable"></td>
             <td class="calendartable"></td>
             <td class="calendartable">1</td>
             <td class="calendartable">2</td>
         </tr>
         <tr class="calendartable">
             <td class="calendartable">3</td>
             <td class="calendartable">4</td>
             <td class="calendartable">5</td>
             <td class="calendartable">6</td>
             <td class="calendartable">7</td>
             <td class="calendartable">8</td>
             <td class="calendartable">9</td>
         </tr>
         <tr class="calendartable">
             <td class="calendartable">10</td>
             <td class="calendartable">11</td>
             <td class="calendartable">12</td>
             <td class="calendartable">13</td>
             <td class="calendartable">14</td>
             <td class="calendartable">15</td>
             <td class="calendartable">16</td>
         </tr>
         <tr class="calendartable">
             <td class="calendartable">17</td>
             <td class="calendartable">18</td>
             <td class="calendartable">19</td>
             <td class="calendartable">20</td>
             <td class="calendartable">21</td>
             <td class="calendartable">22</td>
             <td class="calendartable">23</td>
         </tr>
         <tr class="calendartable">
             <td class="calendartable">24</td>
             <td class="calendartable">25</td>
             <td class="calendartable">26</td>
             <td class="calendartable">27</td>
             <td class="calendartable">28</td>
             <td class="calendartable">29</td>
             <td class="calendartable">30</td>
         </tr>
         <tr class="calendartable">
             <td class="calendartable" colspan="7">День Бехти</td>
         </tr>
     </table>
       </td>
   </tr>
   <tr>
       <td class="calendartable" style="vertical-align: bottom;" rowspan="2">
        <div class="calendarvertical yearperiod bottomspace">Второе полугодие</div>
       </td>
       <td class="calendartable" style="vertical-align: bottom;">
        <div class="calendarvertical yearperiod bottomspace">Третий квартал</div>
       </td>
       <td>
           <table class="calendartable">
         <tr class="calendartable">
             <td class="calendartable" colspan="7" style="text-align: center;">Седьмой месяц</td>
         </tr>
         <tr class="calendartable">
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">1<sup>-ый</sup></div></td>
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">2<sup>-ой</sup></div></td>
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">3<sup>-ий</sup></div></td>
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">4<sup>-ый</sup></div></td>
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">5<sup>-ый</sup></div></td>
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">6<sup>-ой</sup></div></td>
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">7<sup>-ой</sup></div></td>
         </tr>
         <tr class="calendartable">
             <td class="calendartable">1</td>
             <td class="calendartable">2</td>
             <td class="calendartable">3</td>
             <td class="calendartable">4</td>
             <td class="calendartable">5</td>
             <td class="calendartable">6</td>
             <td class="calendartable">7</td>
         </tr>
         <tr class="calendartable">
             <td class="calendartable">8</td>
             <td class="calendartable">9</td>
             <td class="calendartable">10</td>
             <td class="calendartable">11</td>
             <td class="calendartable">12</td>
             <td class="calendartable">13</td>
             <td class="calendartable">14</td>
         </tr>
         <tr class="calendartable">
             <td class="calendartable">15</td>
             <td class="calendartable">16</td>
             <td class="calendartable">17</td>
             <td class="calendartable">18</td>
             <td class="calendartable">19</td>
             <td class="calendartable">20</td>
             <td class="calendartable">21</td>
         </tr>
         <tr class="calendartable">
             <td class="calendartable">22</td>
             <td class="calendartable">23</td>
             <td class="calendartable">24</td>
             <td class="calendartable">25</td>
             <td class="calendartable">26</td>
             <td class="calendartable">27</td>
             <td class="calendartable">28</td>
         </tr>
         <tr class="calendartable">
             <td class="calendartable">29</td>
             <td class="calendartable">30</td>
             <td class="calendartable">31</td>
             <td class="calendartable"></td>
             <td class="calendartable"></td>
             <td class="calendartable"></td>
             <td class="calendartable"></td>
         </tr>
     </table>
       </td>
       <td>
           <table class="calendartable">
         <tr class="calendartable">
             <td class="calendartable" colspan="7" style="text-align: center;">Восьмой месяц</td>
         </tr>
         <tr class="calendartable">
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">1<sup>-ый</sup></div></td>
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">2<sup>-ой</sup></div></td>
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">3<sup>-ий</sup></div></td>
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">4<sup>-ый</sup></div></td>
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">5<sup>-ый</sup></div></td>
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">6<sup>-ой</sup></div></td>
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">7<sup>-ой</sup></div></td>
         </tr>
         <tr class="calendartable">
             <td class="calendartable"></td>
             <td class="calendartable"></td>
             <td class="calendartable"></td>
             <td class="calendartable">1</td>
             <td class="calendartable">2</td>
             <td class="calendartable">3</td>
             <td class="calendartable">4</td>
         </tr>
         <tr class="calendartable">
             <td class="calendartable">5</td>
             <td class="calendartable">6</td>
             <td class="calendartable">7</td>
             <td class="calendartable">8</td>
             <td class="calendartable">9</td>
             <td class="calendartable">10</td>
             <td class="calendartable">11</td>
         </tr>
         <tr class="calendartable">
             <td class="calendartable">12</td>
             <td class="calendartable">13</td>
             <td class="calendartable">14</td>
             <td class="calendartable">15</td>
             <td class="calendartable">16</td>
             <td class="calendartable">17</td>
             <td class="calendartable">18</td>
         </tr>
         <tr class="calendartable">
             <td class="calendartable">19</td>
             <td class="calendartable">20</td>
             <td class="calendartable">21</td>
             <td class="calendartable">22</td>
             <td class="calendartable">23</td>
             <td class="calendartable">24</td>
             <td class="calendartable">25</td>
         </tr>
         <tr class="calendartable">
             <td class="calendartable">26</td>
             <td class="calendartable">27</td>
             <td class="calendartable">28</td>
             <td class="calendartable">29</td>
             <td class="calendartable">30</td>
             <td class="calendartable"></td>
             <td class="calendartable"></td>
         </tr>
     </table>
       </td>
       <td>
           <table class="calendartable">
         <tr class="calendartable">
             <td class="calendartable" colspan="7" style="text-align: center;">Девятый месяц</td>
         </tr>
         <tr class="calendartable">
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">1<sup>-ый</sup></div></td>
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">2<sup>-ой</sup></div></td>
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">3<sup>-ий</sup></div></td>
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">4<sup>-ый</sup></div></td>
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">5<sup>-ый</sup></div></td>
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">6<sup>-ой</sup></div></td>
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">7<sup>-ой</sup></div></td>
         </tr>
         <tr class="calendartable">
             <td class="calendartable"></td>
             <td class="calendartable"></td>
             <td class="calendartable"></td>
             <td class="calendartable"></td>
             <td class="calendartable"></td>
             <td class="calendartable">1</td>
             <td class="calendartable">2</td>
         </tr>
         <tr class="calendartable">
             <td class="calendartable">3</td>
             <td class="calendartable">4</td>
             <td class="calendartable">5</td>
             <td class="calendartable">6</td>
             <td class="calendartable">7</td>
             <td class="calendartable">8</td>
             <td class="calendartable">9</td>
         </tr>
         <tr class="calendartable">
             <td class="calendartable">10</td>
             <td class="calendartable">11</td>
             <td class="calendartable">12</td>
             <td class="calendartable">13</td>
             <td class="calendartable">14</td>
             <td class="calendartable">15</td>
             <td class="calendartable">16</td>
         </tr>
         <tr class="calendartable">
             <td class="calendartable">17</td>
             <td class="calendartable">18</td>
             <td class="calendartable">19</td>
             <td class="calendartable">20</td>
             <td class="calendartable">21</td>
             <td class="calendartable">22</td>
             <td class="calendartable">23</td>
         </tr>
         <tr class="calendartable">
             <td class="calendartable">24</td>
             <td class="calendartable">25</td>
             <td class="calendartable">26</td>
             <td class="calendartable">27</td>
             <td class="calendartable">28</td>
             <td class="calendartable">29</td>
             <td class="calendartable">30</td>
         </tr>
     </table>
       </td>
   </tr>
   <tr>
       <td class="calendartable" style="vertical-align: bottom;">
        <div class="calendarvertical yearperiod bottomspace">Четвёртый квартал</div>
       </td>
       <td style="vertical-align: top">
           <table class="calendartable">
       <tr class="calendartable">
         <td class="calendartable" 
                   colspan="7" 
                   style="text-align: center;">
                  Месец Десети
               </td>
       </tr>
       <tr class="calendartable">
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">1<sup>-ый</sup></div></td>
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">2<sup>-ой</sup></div></td>
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">3<sup>-ий</sup></div></td>
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">4<sup>-ый</sup></div></td>
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">5<sup>-ый</sup></div></td>
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">6<sup>-ой</sup></div></td>
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">7<sup>-ой</sup></div></td>
       </tr>
       <tr class="calendartable">
         <td class="calendartable">1</td>
         <td class="calendartable">2</td>
         <td class="calendartable">3</td>
         <td class="calendartable">4</td>
         <td class="calendartable">5</td>
         <td class="calendartable">6</td>
         <td class="calendartable">7</td>
       </tr>
       <tr class="calendartable">
         <td class="calendartable">8</td>
         <td class="calendartable">9</td>
         <td class="calendartable">10</td>
         <td class="calendartable">11</td>
         <td class="calendartable">12</td>
         <td class="calendartable">13</td>
         <td class="calendartable">14</td>
       </tr>
       <tr class="calendartable">
         <td class="calendartable">15</td>
         <td class="calendartable">16</td>
         <td class="calendartable">17</td>
         <td class="calendartable">18</td>
         <td class="calendartable">19</td>
         <td class="calendartable">20</td>
         <td class="calendartable">21</td>
       </tr>
       <tr class="calendartable">
         <td class="calendartable">22</td>
         <td class="calendartable">23</td>
         <td class="calendartable">24</td>
         <td class="calendartable">25</td>
         <td class="calendartable">26</td>
         <td class="calendartable">27</td>
         <td class="calendartable">28</td>
       </tr>
       <tr class="calendartable">
         <td class="calendartable">29</td>
         <td class="calendartable">30</td>
         <td class="calendartable">31</td>
         <td class="calendartable"></td>
         <td class="calendartable"></td>
         <td class="calendartable"></td>
         <td class="calendartable"></td>
       </tr>
     </table>
       </td>
       <td style="vertical-align: top">
           <table class="calendartable">
       <tr class="calendartable">
         <td class="calendartable" 
                   colspan="7" 
                   style="text-align: center;">
                 Одиннадцатый месяц
               </td>
       </tr>
       <tr class="calendartable">
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">1<sup>-ый</sup></div></td>
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">2<sup>-ой</sup></div></td>
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">3<sup>-ий</sup></div></td>
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">4<sup>-ый</sup></div></td>
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">5<sup>-ый</sup></div></td>
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">6<sup>-ой</sup></div></td>
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">7<sup>-ой</sup></div></td>
       </tr>
       <tr class="calendartable">
         <td class="calendartable"></td>
         <td class="calendartable"></td>
         <td class="calendartable"></td>
         <td class="calendartable">1</td>
         <td class="calendartable">2</td>
         <td class="calendartable">3</td>
         <td class="calendartable">4</td>
       </tr>
       <tr class="calendartable">
         <td class="calendartable">5</td>
         <td class="calendartable">6</td>
         <td class="calendartable">7</td>
         <td class="calendartable">8</td>
         <td class="calendartable">9</td>
         <td class="calendartable">10</td>
         <td class="calendartable">11</td>
       </tr>
       <tr class="calendartable">
         <td class="calendartable">12</td>
         <td class="calendartable">13</td>
         <td class="calendartable">14</td>
         <td class="calendartable">15</td>
         <td class="calendartable">16</td>
         <td class="calendartable">17</td>
         <td class="calendartable">18</td>
       </tr>
       <tr class="calendartable">
         <td class="calendartable">19</td>
         <td class="calendartable">20</td>
         <td class="calendartable">21</td>
         <td class="calendartable">22</td>
         <td class="calendartable">23</td>
         <td class="calendartable">24</td>
         <td class="calendartable">25</td>
       </tr>
       <tr class="calendartable">
         <td class="calendartable">26</td>
         <td class="calendartable">27</td>
         <td class="calendartable">28</td>
         <td class="calendartable">29</td>
         <td class="calendartable">30</td>
         <td class="calendartable"></td>
         <td class="calendartable"></td>
       </tr>
     </table>
       </td>
       <td style="vertical-align: top">
           <table class="calendartable">
      <tr class="calendartable">
        <td class="calendartable" 
                  colspan="7" 
                  style="text-align: center;">
               Двенадцатый месяц
              </td>
      </tr>
      <tr class="calendartable">
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">1<sup>-ый</sup></div></td>
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">2<sup>-ой</sup></div></td>
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">3<sup>-ий</sup></div></td>
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">4<sup>-ый</sup></div></td>
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">5<sup>-ый</sup></div></td>
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">6<sup>-ой</sup></div></td>
             <td class="calendarweekrow"><div class="calendarvertical dayofweek">7<sup>-ой</sup></div></td>
      </tr>
      <tr class="calendartable">
        <td class="calendartable"></td>
        <td class="calendartable"></td>
        <td class="calendartable"></td>
        <td class="calendartable"></td>
        <td class="calendartable"></td>
        <td class="calendartable">1</td>
        <td class="calendartable">2</td>
      </tr>
      <tr class="calendartable">
        <td class="calendartable">3</td>
        <td class="calendartable">4</td>
        <td class="calendartable">5</td>
        <td class="calendartable">6</td>
        <td class="calendartable">7</td>
        <td class="calendartable">8</td>
        <td class="calendartable">9</td>
      </tr>
      <tr class="calendartable">
        <td class="calendartable">10</td>
        <td class="calendartable">11</td>
        <td class="calendartable">12</td>
        <td class="calendartable">13</td>
        <td class="calendartable">14</td>
        <td class="calendartable">15</td>
        <td class="calendartable">16</td>
      </tr>
      <tr class="calendartable">
        <td class="calendartable">17</td>
        <td class="calendartable">18</td>
        <td class="calendartable">19</td>
        <td class="calendartable">20</td>
        <td class="calendartable">21</td>
        <td class="calendartable">22</td>
        <td class="calendartable">23</td>
      </tr>
      <tr class="calendartable">
        <td class="calendartable">24</td>
        <td class="calendartable">25</td>
        <td class="calendartable">26</td>
        <td class="calendartable">27</td>
        <td class="calendartable">28</td>
        <td class="calendartable">29</td>
        <td class="calendartable">30</td>
      </tr>
      <tr class="calendartable">
        <td class="calendartable" colspan="7">День Ени</td>
      </tr>
     </table>
       </td>
   </tr>
</table>
Предполагается, что дни Ени и Бехти не входят также и в состав недель.
Это так называемые дни, которые &#xab;не считаются&#xbb;. Без их учёта остальные дни, 
которые принимаются в расчёт, образуют ровно 52 полные недели.
Таким образом, если год начинается в понедельник, то и следующий год будет начинаться в понедельник.
Каждая календарная дата навсегда остаётся закреплённой за определённым днём недели.
<br/><br/>
Некоторые исследователи предполагают, что болгарская неделя начиналась с воскресенья. 
Основанием для такого предположения служит название дня &#xab;среда&#xbb;, 
имеющее значение &#xab;середина (недели)&#xbb;.<br/>
Альтернативное предположение состоит в том, что первым днём считался понедельник. 
Основанием для этой версии служат названия дней &#xab;вторник&#xbb;, &#xab;четверг&#xbb; и &#xab;пятница&#xbb;, 
имеющие значения соответственно &#xab;второй&#xbb;, &#xab;четвёртый&#xbb; и &#xab;пятый&#xbb;. 
То есть если вторник — второй день, то понедельник должен быть первым.<br/>
В нашей модели мы используем условные названия дней недели: 
1<sup>-ый</sup>, 2<sup>-ой</sup>, 3<sup>-ий</sup>, 
4<sup>-ый</sup>, 5<sup>-ый</sup>, 6<sup>-ой</sup> и 
7<sup>-ой</sup>.
<br/><br/>
В любом случае дни болгарской недели не совпадали с днями недели, 
которые мы отсчитываем по современному григорианскому календарю.
Это объясняется тем, что в современном календаре нет дней, которые 
не учитываются и не входят в состав недели. 
Как мы уже говорили, в болгарском календаре такими днями являются Ени и Бехти.
<br/><br/>
В нашей модели болгарского календаря дни недели показаны так, как они соответствуют современному григорианскому календарю.
<br/>
<br/>
<a name="poyasnenie1">* - Существуют также гипотезы, согласно которым в 
  каждом квартале первый и второй месяцы насчитывали по 30 дней, 
  а третий месяц — 31 день. Общим для всех гипотез является то, 
  что год делится на кварталы продолжительностью по 91 дню.</a>

<br/>
<br/>
<br/>
<h3><a name="cikli">Циклы коррекции календаря</a></h3>
Тропический год — то есть время, за которое Земля совершает один 
полный оборот вокруг Солнца, — составляет 365,242 190 419 земных 
суток, то есть 365 дней, 5 часов, 48 минут и 45,5 секунды. 
Таким образом, при календарном годе продолжительностью 365 дней 
календарь ежегодно опережает тропический год примерно на 
четверть суток (5 часов, 48 минут и 45,5 секунды). 
За 4 года календарный год уже начинается приблизительно на 
1 день раньше, чем Земля завершает свой оборот вокруг Солнца.
<br/><br/>
Это несоответствие требует корректировки календаря путём 
добавления високосного дня один раз в четыре года — 
так называемого дня Бехти, который добавляется в конце 
6<sup>-го</sup> месяца. Однако этой корректировки недостаточно, 
поскольку календарь опережает тропический год не ровно на 
один день (24 часа), а на 23 часа, 15 минут и 2 секунды. 
Поэтому после добавления високосного дня календарь начинает отставать.
<br/><br/>
Это требует системы дополнительных корректировок. 
Данная система разделяет календарь на периоды, как показано ниже.
<br/>
<h4><a name="4g">Четырёхлетний период</a></h4>
Один раз в четыре года в календарный год добавляется дополнительный 
день Бехти в конце 6<sup>-го</sup> месяца.
Годы, в которые добавляется високосный день Бехти, мы будем называть високосными, 
а годы, в которые такой день не добавляется, — невисокосными.
<br/><br/>
<table>
   <tr>
    <td class="calendartable" style="background-color: rgba(200, 200, 200, 0.5); text-align: center; font-weight: normal">
          Первый невисокосный<br/>год
    </td>
    <td class="calendartable" style="background-color: rgba(200, 200, 200, 0.5); text-align: center; font-weight: normal">
          Второй невисокосный<br/>год
    </td>
    <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: center; font-weight: normal">
          Третий невисокосный<br/>год
    </td>
    <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: center; font-weight: bold">
          Четвёртый ВИСОКОСНЫЙ<br/>год
    </td>
   </tr>
</table>
<h4><a name="12g">Двенадцатилетний период</a></h4>
Три четырёхлетних периода образуют один двенадцатилетний период.
Этот период не предусматривает календарной коррекции, но примечателен тем, 
что каждому году двенадцатилетнего цикла соответствует определённое животное, 
поэтому цикл и называется животным.
Разные исследователи предлагают различную последовательность животных, 
а также разное животное, с которого начинается цикл. 
Спорными являются и названия животных. Вот несколько примеров:
<br/>
<br/>
<table style="border-collapse: collapse">
  <tr>
     <!-- <td class="calendartdrightseparator" rowspan="3">&nbsp;</td> -->
     <td class="calendartable" style="border-width: 0px;">&nbsp;</td>
     <td class="calendartable" colspan="6" style="text-align: center">Според</td>
  </tr>
  <tr>
     <td class="calendartable" style="border-width: 0px;">&nbsp;</td>
     <td class="calendartable" style="text-align: center; background-color: rgba(255, 70, 70, 0.4);" colspan="2">Георги Кръстев</td>
     <td class="calendartable" style="text-align: center; background-color: rgba(200, 200, 200, 0.5)" colspan="2">Йордан Вълчев</td>
     <td class="calendartable" style="text-align: center; background-color: rgba(70, 70, 255, 0.4);" colspan="2">Петър Добрев</td>
  </tr>
  <tr>
     <td class="calendartable" style="border-width: 0px;">&nbsp;</td>
     <td class="calendartable" style="text-align: left; font-weight: bold; background-color: rgba(255, 70, 70, 0.4);">животное</td>
     <td class="calendartable" style="text-align: left; font-weight: bold; background-color: rgba(255, 70, 70, 0.4);">имена</td>
     <td class="calendartable" style="text-align: left; font-weight: bold; background-color: rgba(200, 200, 200, 0.5)">животное</td>
     <td class="calendartable" style="text-align: left; font-weight: bold; background-color: rgba(200, 200, 200, 0.5)">имена</td>
     <td class="calendartable" style="text-align: left; font-weight: bold; background-color: rgba(70, 70, 255, 0.4);">животное</td>
     <td class="calendartable" style="text-align: left; font-weight: bold; background-color: rgba(70, 70, 255, 0.4);">имена</td>
  </tr>
  <tr>
     <td class="calendartable" style="border-width: 0px;font-family: animals; font-size: 20px; color: black">P<!-- Pig --></td>
     <td class="calendartable" style="text-align: left; background-color: rgba(255, 70, 70, 0.4);">Свинья</td>
     <td class="calendartable" style="text-align: left; background-color: rgba(255, 70, 70, 0.4);">Докс</td>
     <td class="calendartable" style="text-align: left; background-color: rgba(200, 200, 200, 0.5)">Свинья</td>
     <td class="calendartable" style="text-align: left; background-color: rgba(200, 200, 200, 0.5)">докс, док, прасе</td>
     <td class="calendartable" style="text-align: left; border-width: 0px;"></td>
     <td class="calendartable" style="text-align: left; border-width: 0px;"></td>
  </tr>
  <tr class="calendartable">
     <td class="calendartable" style="border-width: 0px;font-family: animals; font-size: 20px; color: black">&#81;<!-- Maus --></td>
     <td class="calendartable" style="text-align: left; background-color: rgba(255, 70, 70, 0.4);">Мышь</td>
     <td class="calendartable" style="text-align: left; background-color: rgba(255, 70, 70, 0.4);">Каран</td>
     <td class="calendartable" style="text-align: left; background-color: rgba(200, 200, 200, 0.5)">Мышь</td>
     <td class="calendartable" style="text-align: left; background-color: rgba(200, 200, 200, 0.5)">сомор, шъши</td>
     <td class="calendartable" style="text-align: left; background-color: rgba(70, 70, 255, 0.4);">Мышь</td>
     <td class="calendartable" style="text-align: left; background-color: rgba(70, 70, 255, 0.4);">Сомор</td>
  </tr>
  <tr class="calendartable">
     <td class="calendartable" style="border-width: 0px;font-family: animals; font-size: 20px; color: black">&#89;<!-- Caw  --></td>
     <td class="calendartable" style="text-align: left; background-color: rgba(255, 70, 70, 0.4);">Вол</td>
     <td class="calendartable" style="text-align: left; background-color: rgba(255, 70, 70, 0.4);">Шегор</td>
     <td class="calendartable" style="text-align: left; background-color: rgba(200, 200, 200, 0.5)">Бык</td>
     <td class="calendartable" style="text-align: left; background-color: rgba(200, 200, 200, 0.5)">шегор, куврат, буза, бусман</td>
     <td class="calendartable" style="text-align: left; background-color: rgba(70, 70, 255, 0.4);">Бык</td>
     <td class="calendartable" style="text-align: left; background-color: rgba(70, 70, 255, 0.4);">Шегор</td>
  </tr>
  <tr class="calendartable">
     <td class="calendartable" style="border-width: 0px;font-family: animals; font-size: 20px; color: black">&#121;<!-- Bars --></td>
     <td class="calendartable" style="text-align: left; background-color: rgba(255, 70, 70, 0.4);">Барс</td>
     <td class="calendartable" style="text-align: left; background-color: rgba(255, 70, 70, 0.4);">Баръс</td>
     <td class="calendartable" style="text-align: left; background-color: rgba(200, 200, 200, 0.5)">Тигр</td>
     <td class="calendartable" style="text-align: left; background-color: rgba(200, 200, 200, 0.5)">барс, паръс, баръс</td>
     <td class="calendartable" style="text-align: left; background-color: rgba(70, 70, 255, 0.4);">-</td>
     <td class="calendartable" style="text-align: left; background-color: rgba(70, 70, 255, 0.4);">-</td>
  </tr>
  <tr class="calendartable">
     <td class="calendartable" style="border-width: 0px;font-family: animals; font-size: 20px; color: black">&#114;<!-- Rabbit --></td>
     <td class="calendartable" style="text-align: left; background-color: rgba(255, 70, 70, 0.4);">Заяц</td>
     <td class="calendartable" style="text-align: left; background-color: rgba(255, 70, 70, 0.4);">Дван</td>
     <td class="calendartable" style="text-align: left; background-color: rgba(200, 200, 200, 0.5)">Заяц</td>
     <td class="calendartable" style="text-align: left; background-color: rgba(200, 200, 200, 0.5)">дванш</td>
     <td class="calendartable" style="text-align: left; background-color: rgba(70, 70, 255, 0.4);">Заяц</td>
     <td class="calendartable" style="text-align: left; background-color: rgba(70, 70, 255, 0.4);">Дван</td>
  </tr>
  <tr class="calendartable">
     <td class="calendartable" style="border-width: 0px;font-family: animals; font-size: 20px; color: black">&#71;<!-- Dragon --></td>
     <td class="calendartable" style="text-align: left; background-color: rgba(255, 70, 70, 0.4);">Дракон</td>
     <td class="calendartable" style="text-align: left; background-color: rgba(255, 70, 70, 0.4);">Хала</td>
     <td class="calendartable" style="text-align: left; background-color: rgba(200, 200, 200, 0.5)">Змей</td>
     <td class="calendartable" style="text-align: left; background-color: rgba(200, 200, 200, 0.5)">вер, драгун, кала, слав</td>
     <td class="calendartable" style="text-align: left; background-color: rgba(70, 70, 255, 0.4);">Дракон</td>
     <td class="calendartable" style="text-align: left; background-color: rgba(70, 70, 255, 0.4);">Вер</td>
  </tr>
  <tr class="calendartable">
     <td class="calendartable" style="border-width: 0px;font-family: animals; font-size: 20px; color: black">&#119;<!--Snake--></td>
     <td class="calendartable" style="text-align: left; background-color: rgba(255, 70, 70, 0.4);">Змея</td>
     <td class="calendartable" style="text-align: left; background-color: rgba(255, 70, 70, 0.4);"></td>
     <td class="calendartable" style="text-align: left; background-color: rgba(200, 200, 200, 0.5)">Змея</td>
     <td class="calendartable" style="text-align: left; background-color: rgba(200, 200, 200, 0.5)">дилом, делян, аттила</td>
     <td class="calendartable" style="text-align: left; background-color: rgba(70, 70, 255, 0.4);">Змея</td>
     <td class="calendartable" style="text-align: left; background-color: rgba(70, 70, 255, 0.4);">Дилом</td>
  </tr>
  <tr class="calendartable">
     <td class="calendartable" style="border-width: 0px;font-family: animals; font-size: 20px; color: black">&#104;<!-- Horse--></td>
     <td class="calendartable" style="text-align: left; background-color: rgba(255, 70, 70, 0.4);">Конь</td>
     <td class="calendartable" style="text-align: left; background-color: rgba(255, 70, 70, 0.4);">Таг</td>
     <td class="calendartable" style="text-align: left; background-color: rgba(200, 200, 200, 0.5)">Конь</td>
     <td class="calendartable" style="text-align: left; background-color: rgba(200, 200, 200, 0.5)">тек, таг, тих, алаша</td>
     <td class="calendartable" style="text-align: left; background-color: rgba(70, 70, 255, 0.4);">Конь</td>
     <td class="calendartable" style="text-align: left; background-color: rgba(70, 70, 255, 0.4);">Теку</td>
  </tr>
  <tr class="calendartable">
     <td class="calendartable" style="border-width: 0px;font-family: animals; font-size: 20px; color: black">&#113;<!-- Monkey --></td>
     <td class="calendartable" style="text-align: left; background-color: rgba(255, 70, 70, 0.4);">Обезьяна</td>
     <td class="calendartable" style="text-align: left; background-color: rgba(255, 70, 70, 0.4);">Писин</td>
     <td class="calendartable" style="text-align: left; background-color: rgba(200, 200, 200, 0.5)">Обезьяна</td>
     <td class="calendartable" style="text-align: left; background-color: rgba(200, 200, 200, 0.5)">песин, писин</td>
     <td class="calendartable" style="text-align: left; background-color: rgba(70, 70, 255, 0.4);">-</td>
     <td class="calendartable" style="text-align: left; background-color: rgba(70, 70, 255, 0.4);">-</td>
  </tr>
  <tr class="calendartable">
     <td class="calendartable" style="border-width: 0px;font-family: animals; font-size: 20px; color: black">&#88;<!-- Ram--></td>
     <td class="calendartable" style="text-align: left; background-color: rgba(255, 70, 70, 0.4);">Овен</td>
     <td class="calendartable" style="text-align: left; background-color: rgba(255, 70, 70, 0.4);"></td>
     <td class="calendartable" style="text-align: left; background-color: rgba(200, 200, 200, 0.5)">Баран</td>
     <td class="calendartable" style="text-align: left; background-color: rgba(200, 200, 200, 0.5)">суръх, север, расате</td>
     <td class="calendartable" style="text-align: left; background-color: rgba(70, 70, 255, 0.4);">-</td>
     <td class="calendartable" style="text-align: left; background-color: rgba(70, 70, 255, 0.4);">-</td>
  </tr>
  <tr class="calendartable">
     <td class="calendartable" style="border-width: 0px;font-family: animals; font-size: 20px; color: black">&#117;<!-- Cock--></td>
     <td class="calendartable" style="text-align: left; background-color: rgba(255, 70, 70, 0.4);">Петух</td>
     <td class="calendartable" style="text-align: left; background-color: rgba(255, 70, 70, 0.4);">Тох</td>
     <td class="calendartable" style="text-align: left; background-color: rgba(200, 200, 200, 0.5)">Петух</td>
     <td class="calendartable" style="text-align: left; background-color: rgba(200, 200, 200, 0.5)">тох, тах</td>
     <td class="calendartable" style="text-align: left; background-color: rgba(70, 70, 255, 0.4);">Петух</td>
     <td class="calendartable" style="text-align: left; background-color: rgba(70, 70, 255, 0.4);">Тох</td>
  </tr>
  <tr class="calendartable">
     <td class="calendartable" style="border-width: 0px;font-family: animals; font-size: 20px; color: black">&#73;<!-- Dog--></td>
     <td class="calendartable" style="text-align: left; background-color: rgba(255, 70, 70, 0.4);">Собака</td>
     <td class="calendartable" style="text-align: left; background-color: rgba(255, 70, 70, 0.4);">Етх</td>
     <td class="calendartable" style="text-align: left; background-color: rgba(200, 200, 200, 0.5)">Собака</td>
     <td class="calendartable" style="text-align: left; background-color: rgba(200, 200, 200, 0.5)">етх</td>
     <td class="calendartable" style="text-align: left; background-color: rgba(70, 70, 255, 0.4);">Собака</td>
     <td class="calendartable" style="text-align: left; background-color: rgba(70, 70, 255, 0.4);">Етх</td>
  </tr>
  <tr>
     <td class="calendartable" style="border-width: 0px;font-family: animals; font-size: 20px; color: black">P<!-- Pig --></td>
     <td class="calendartable" style="text-align: left; border-width: 0px;"></td>
     <td class="calendartable" style="text-align: left; border-width: 0px;"></td>
     <td class="calendartable" style="text-align: left; border-width: 0px;"></td>
     <td class="calendartable" style="text-align: left; border-width: 0px;"></td>
     <td class="calendartable" style="text-align: left; background-color: rgba(70, 70, 255, 0.4);">Кабан</td>
     <td class="calendartable" style="text-align: left; background-color: rgba(70, 70, 255, 0.4);">Дохс</td>
  </tr>
</table>
<br/>
Каждый двенадцатилетний период был либо мужским, либо женским. 
В мужской период все годы, входившие в него, были мужскими — 
им соответствовали животные мужского пола. 
В женский период годы соответствовали животным женского пола.

Двенадцатилетние периоды последовательно чередовались: мужской и женский.
<br/><br/> 
<h4><a name="60g">Шестидесятилетний период (звёздный день)</a></h4>
Период в 60 лет, или 5 двенадцатилетних циклов, или 15 четырёхлетних циклов, условно названный Йорданом Вылчевым «звёздным днём».
Поскольку 60-летний цикл кратен 4, он, как правило, заканчивается високосным годом. 
Такой звёздный день будем называть високосным звёздным днём. <br/>
<br/>
В определённых случаях, для календарной коррекции, 
возникает необходимость исключить високосный день 
из последнего года 60-летнего звёздного дня. 
В таком случае будем называть звёздный день невисокосным.<br/><br/>
<table>
<tr>
  <td style="text-align: center;">
      ВИСОКОСНЫЙ ЗВЁЗДНЫЙ ДЕНЬ
  </td>
  <td style="text-align: center;">
      НЕВИСОКОСНЫЙ ЗВЁЗДНЫЙ ДЕНЬ
  </td>
</tr>
<tr>
  <td style="text-align: center;">
     <table border="0" style="margin: 10px; border: 10px;">
          <tr>
             <td class="calendartable bottomspace" style="vertical-align: bottom; background-color: #333333; color: white;" rowspan="12">
                <div class="calendarvertical coloryears" style="color: white">Ч Ё Р Н О</div>
             </td>
             <td class="calendartable bottomspace" style="vertical-align: bottom; background-color: #333333; color: white;" rowspan="12">
                <div class="calendarvertical l2years" style="color: white">12-летний цикл 1.</div>
             </td>
             <td class="calendartable bottomspace" style="vertical-align: bottom; background-color: #333333; color: white;" rowspan="4">
                <div class="calendarvertical fouryears">4 год. 1</div>
             </td>
             <td class="calendartable" style="text-align: center; background-color: #333333; color: white;">
                &#x2116; 1. 
             </td>
             <td class="calendartable" style="text-align: center; background-color: #333333; color: white;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" style="text-align: center; background-color: #333333; color: white;">
                &#x2116; 2. 
             </td>
             <td class="calendartable" style="text-align: center; background-color: #333333; color: white;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" style="text-align: center; background-color: #333333; color: white;">
                &#x2116; 3. 
             </td>
             <td class="calendartable" style="text-align: center; background-color: #333333; color: white;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" 
                 style="text-align: center; background-color: black; color: white; font-weight: bold;">
                &#x2116; 4.
             </td>
             <td class="calendartable" 
                 style="text-align: center; background-color: black; color: white; font-weight: bold;">
                Високосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable bottomspace" style="vertical-align: bottom; background-color: #333333; color: white;" rowspan="4">
                <div class="calendarvertical fouryears">4 год. 2</div>
             </td>
             <td class="calendartable" style="text-align: center; background-color: #333333; color: white;">
                &#x2116; 5.
             </td>
             <td class="calendartable" style="text-align: center; background-color: #333333; color: white;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" style="text-align: center; background-color: #333333; color: white;">
                &#x2116; 6.
             </td>
             <td class="calendartable" style="text-align: center; background-color: #333333; color: white;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" style="text-align: center; background-color: #333333; color: white;">
                &#x2116; 7.
             </td>
             <td class="calendartable" style="text-align: center; background-color: #333333; color: white;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" 
                 style="text-align: center; background-color: black; color: white; font-weight: bold;">
                &#x2116; 8.
             </td>
             <td class="calendartable" 
                 style="text-align: center; background-color: black; color: white; font-weight: bold;">
                Високосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable bottomspace" style="vertical-align: bottom; background-color: #333333; color: white;" rowspan="4">
                <div class="calendarvertical fouryears">4 год. 3</div>
             </td>
             <td class="calendartable" style="text-align: center; background-color: #333333; color: white;">
                &#x2116; 9.
             </td>
             <td class="calendartable" style="text-align: center; background-color: #333333; color: white;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" style="text-align: center; background-color: #333333; color: white;">
                &#x2116; 10;
             </td>
             <td class="calendartable" style="text-align: center; background-color: #333333; color: white;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" style="text-align: center; background-color: #333333; color: white;">
                &#x2116; 11;
             </td>
             <td class="calendartable" style="text-align: center; background-color: #333333; color: white;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" 
                 style="text-align: center; background-color: black; color: white; font-weight: bold;">
                &#x2116; 12.
             </td>
             <td class="calendartable" 
                 style="text-align: center; background-color: black; color: white; font-weight: bold;">
                Високосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable bottomspace" style="vertical-align: bottom; background-color: #FF7777;" rowspan="12">
                <div class="calendarvertical coloryears">К Р А С Н О Е</div>
             </td>
             <td class="calendartable bottomspace" style="vertical-align: bottom; background-color: #FF7777;" rowspan="12">
                <div class="calendarvertical l2years">12-летний цикл 2.</div>
             </td>
             <td class="calendartable bottomspace" style="vertical-align: bottom; background-color: #FF7777" rowspan="4">
                <div class="calendarvertical fouryears">4 год. 4</div>
             </td>
             <td class="calendartable" style="text-align: center; background-color: #FF7777;">
                &#x2116; 13.
             </td>
             <td class="calendartable" style="text-align: center; background-color: #FF7777;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" style="text-align: center; background-color: #FF7777;">
                &#x2116; 14.
             </td>
             <td class="calendartable" style="text-align: center; background-color: #FF7777;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" style="text-align: center; background-color: #FF7777;">
                &#x2116; 15.
             </td>
             <td class="calendartable" style="text-align: center; background-color: #FF7777;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" 
                 style="text-align: center; background-color: red; font-weight: bold;">
                &#x2116; 16.
             </td>
             <td class="calendartable" 
                 style="text-align: center; background-color: red; font-weight: bold;">
                Високосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable bottomspace" style="vertical-align: bottom; background-color: #FF7777;" rowspan="4">
                <div class="calendarvertical fouryears">4 год. 5</div>
             </td>
             <td class="calendartable" style="text-align: center; background-color: #FF7777;">
                &#x2116; 17.
             </td>
             <td class="calendartable" style="text-align: center; background-color: #FF7777;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" style="text-align: center; background-color: #FF7777;">
                &#x2116; 18.
             </td>
             <td class="calendartable" style="text-align: center; background-color: #FF7777;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" style="text-align: center; background-color: #FF7777;">
                &#x2116; 19.
             </td>
             <td class="calendartable" style="text-align: center; background-color: #FF7777;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" 
                 style="text-align: center; background-color: red; font-weight: bold;">
                &#x2116; 20.
             </td>
             <td class="calendartable" 
                 style="text-align: center; background-color: red; font-weight: bold;">
                Високосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable bottomspace" style="vertical-align: bottom; background-color: #FF7777;" rowspan="4">
                <div class="calendarvertical fouryears">4 год. 6</div>
             </td>
             <td class="calendartable" style="text-align: center; background-color: #FF7777;">
                &#x2116; 21.
             </td>
             <td class="calendartable" style="text-align: center; background-color: #FF7777;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" style="text-align: center; background-color: #FF7777;">
                &#x2116; 22.
             </td>
             <td class="calendartable" style="text-align: center; background-color: #FF7777;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" style="text-align: center; background-color: #FF7777;">
                &#x2116; 23.
             </td>
             <td class="calendartable" style="text-align: center; background-color: #FF7777;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" 
                 style="text-align: center; background-color: red; font-weight: bold;">
                &#x2116; 24.
             </td>
             <td class="calendartable" 
                 style="text-align: center; background-color: red; font-weight: bold;">
                Високосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable bottomspace" style="vertical-align: bottom; background-color: #FFFF77;" rowspan="12">
                <div class="calendarvertical coloryears">Ж Ё Л Т О</div>
             </td>
             <td class="calendartable bottomspace" style="vertical-align: bottom; background-color: #FFFF77;" rowspan="12">
                <div class="calendarvertical l2years">12-летний цикл 3</div>
             </td>
             <td class="calendartable bottomspace" style="vertical-align: bottom; background-color: #FFFF77;" rowspan="4">
                <div class="calendarvertical fouryears">4 год. 7</div>
             </td>
             <td class="calendartable" style="text-align: center; background-color: #FFFF77;">
                &#x2116; 25.
             </td>
             <td class="calendartable" style="text-align: center; background-color: #FFFF77;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" style="text-align: center; background-color: #FFFF77;">
                &#x2116; 26.
             </td>
             <td class="calendartable" style="text-align: center; background-color: #FFFF77;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" style="text-align: center; background-color: #FFFF77;">
                &#x2116; 27.
             </td>
             <td class="calendartable" style="text-align: center; background-color: #FFFF77;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" 
                 style="text-align: center; background-color: yellow; font-weight: bold;">
                &#x2116; 28.
             </td>
             <td class="calendartable" 
                 style="text-align: center; background-color: yellow; font-weight: bold;">
                Високосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable bottomspace" style="vertical-align: bottom; background-color: #FFFF77;" rowspan="4">
                <div class="calendarvertical fouryears">4 год. 8</div>
             </td>
             <td class="calendartable" style="text-align: center; background-color: #FFFF77;">
                &#x2116; 29.
             </td>
             <td class="calendartable" style="text-align: center; background-color: #FFFF77;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" style="text-align: center; background-color: #FFFF77;">
                &#x2116; 30.
             </td>
             <td class="calendartable" style="text-align: center; background-color: #FFFF77;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" style="text-align: center; background-color: #FFFF77;">
                &#x2116; 31.
             </td>
             <td class="calendartable" style="text-align: center; background-color: #FFFF77;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" 
                 style="text-align: center; background-color: yellow; font-weight: bold;">
                &#x2116; 32.
             </td>
             <td class="calendartable" 
                 style="text-align: center; background-color: yellow; font-weight: bold;">
                Високосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable bottomspace" style="vertical-align: bottom; background-color: #FFFF77;" rowspan="4">
                <div class="calendarvertical fouryears">4 год. 9</div>
             </td>
             <td class="calendartable" style="text-align: center; background-color: #FFFF77;">
                &#x2116; 33.
             </td>
             <td class="calendartable" style="text-align: center; background-color: #FFFF77;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" style="text-align: center; background-color: #FFFF77;">
                &#x2116; 34.
             </td>
             <td class="calendartable" style="text-align: center; background-color: #FFFF77;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" style="text-align: center; background-color: #FFFF77;">
                &#x2116; 35.
             </td>
             <td class="calendartable" style="text-align: center; background-color: #FFFF77;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" 
                 style="text-align: center; background-color: yellow; font-weight: bold;">
                &#x2116; 36.
             </td>
             <td class="calendartable" 
                 style="text-align: center; background-color: yellow; font-weight: bold;">
                Високосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable bottomspace" style="vertical-align: bottom; background-color: lightblue;" rowspan="12">
                <div class="calendarvertical coloryears">С И Н Е Е</div>
             </td>
             <td class="calendartable bottomspace" style="vertical-align: bottom; background-color: lightblue;" rowspan="12">
                <div class="calendarvertical l2years">12-летний цикл 4.</div>
             </td>
             <td class="calendartable bottomspace" style="vertical-align: bottom; background-color: lightblue;" rowspan="4">
                <div class="calendarvertical fouryears">4 год. 10</div>
             </td>
             <td class="calendartable" style="text-align: center; background-color: lightblue;">
                &#x2116; 37.
             </td>
             <td class="calendartable" style="text-align: center; background-color: lightblue;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" style="text-align: center; background-color: lightblue;">
                &#x2116; 38.
             </td>
             <td class="calendartable" style="text-align: center; background-color: lightblue;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" style="text-align: center; background-color: lightblue;">
                &#x2116; 39.
             </td>
             <td class="calendartable" style="text-align: center; background-color: lightblue;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" 
                 style="text-align: center; background-color: blue; font-weight: bold;">
                &#x2116; 40.
             </td>
             <td class="calendartable" 
                 style="text-align: center; background-color: blue; font-weight: bold;">
                Високосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable bottomspace" style="vertical-align: bottom; background-color: lightblue;" rowspan="4">
                <div class="calendarvertical fouryears">4 год. 11</div>
             </td>
             <td class="calendartable" style="text-align: center; background-color: lightblue;">
                &#x2116; 41.
             </td>
             <td class="calendartable" style="text-align: center; background-color: lightblue;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" style="text-align: center; background-color: lightblue;">
                &#x2116; 42.
             </td>
             <td class="calendartable" style="text-align: center; background-color: lightblue;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" style="text-align: center; background-color: lightblue;">
                &#x2116; 43.
             </td>
             <td class="calendartable" style="text-align: center; background-color: lightblue;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" 
                 style="text-align: center; background-color: blue; font-weight: bold;">
                &#x2116; 44.
             </td>
             <td class="calendartable" 
                 style="text-align: center; background-color: blue; font-weight: bold;">
                Високосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable bottomspace" style="vertical-align: bottom; background-color: lightblue;" rowspan="4">
                <div class="calendarvertical fouryears">4 год. 12</div>
             </td>
             <td class="calendartable" style="text-align: center; background-color: lightblue;">
                &#x2116; 45.
             </td>
             <td class="calendartable" style="text-align: center; background-color: lightblue;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" style="text-align: center; background-color: lightblue;">
                &#x2116; 46.
             </td>
             <td class="calendartable" style="text-align: center; background-color: lightblue;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" style="text-align: center; background-color: lightblue;">
                &#x2116; 47.
             </td>
             <td class="calendartable" style="text-align: center; background-color: lightblue;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" 
                 style="text-align: center; background-color: blue; font-weight: bold;">
                &#x2116; 48.
             </td>
             <td class="calendartable" 
                 style="text-align: center; background-color: blue; font-weight: bold;">
                Високосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable bottomspace" style="vertical-align: bottom; background-color: #DDDDDD;" rowspan="12">
                <div class="calendarvertical coloryears">Б Е Л О Е</div>
             </td>
             <td class="calendartable bottomspace" style="vertical-align: bottom; background-color: #DDDDDD;" rowspan="12">
                <div class="calendarvertical l2years">12-летний цикл 5.</div>
             </td>
             <td class="calendartable bottomspace" style="vertical-align: bottom; background-color: #DDDDDD;" rowspan="4">
                <div class="calendarvertical fouryears">4 год. 13</div>
             </td>
             <td class="calendartable" style="text-align: center; background-color: #DDDDDD">
                &#x2116; 49.
             </td>
             <td class="calendartable" style="text-align: center; background-color: #DDDDDD">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" style="text-align: center; background-color: #DDDDDD">
                &#x2116; 50.
             </td>
             <td class="calendartable" style="text-align: center; background-color: #DDDDDD">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" style="text-align: center; background-color: #DDDDDD">
                &#x2116; 51.
             </td>
             <td class="calendartable" style="text-align: center; background-color: #DDDDDD">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" 
                 style="text-align: center; background-color: white; font-weight: bold;">
                &#x2116; 52.
             </td>
             <td class="calendartable" 
                 style="text-align: center; background-color: white; font-weight: bold;">
                Високосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable bottomspace" style="vertical-align: bottom; background-color: #DDDDDD;" rowspan="4">
                <div class="calendarvertical fouryears">4 год. 14</div>
             </td>
             <td class="calendartable" style="text-align: center; background-color: #DDDDDD;">
                &#x2116; 53.
             </td>
             <td class="calendartable" style="text-align: center; background-color: #DDDDDD;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" style="text-align: center; background-color: #DDDDDD;">
                &#x2116; 54.
             </td>
             <td class="calendartable" style="text-align: center; background-color: #DDDDDD;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" style="text-align: center; background-color: #DDDDDD;">
                &#x2116; 55.
             </td>
             <td class="calendartable" style="text-align: center; background-color: #DDDDDD;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" 
                 style="text-align: center; background-color: white; font-weight: bold;">
                &#x2116; 56.
             </td>
             <td class="calendartable" 
                 style="text-align: center; background-color: white; font-weight: bold;">
                Високосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable bottomspace" style="vertical-align: bottom; background-color: #DDDDDD;" rowspan="4">
                <div class="calendarvertical fouryears">4 год. 15</div>
             </td>
             <td class="calendartable" style="text-align: center; background-color: #DDDDDD;">
                &#x2116; 57.
             </td>
             <td class="calendartable" style="text-align: center; background-color: #DDDDDD;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" style="text-align: center; background-color: #DDDDDD;">
                &#x2116; 58.
             </td>
             <td class="calendartable" style="text-align: center; background-color: #DDDDDD;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" style="text-align: center; background-color: #DDDDDD;">
                &#x2116; 59.
             </td>
             <td class="calendartable" style="text-align: center; background-color: #DDDDDD;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" 
                 style="text-align: center; background-color: white; font-weight: bold;">
                &#x2116; 60.
             </td>
             <td class="calendartable" 
                 style="text-align: center; background-color: white; font-weight: bold;">
                Високосный год
             </td>
          </tr>
     </table>
 
  </td>
  <td style="text-align: center;">
     <table border="0" style="margin: 10px; border: 10px;">
          <tr>
             <td class="calendartable bottomspace" style="vertical-align: bottom; background-color: #333333; color: white;" rowspan="12">
                <div class="calendarvertical coloryears" style="color: white">Ч Ё Р Н О</div>
             </td>
             <td class="calendartable bottomspace" style="vertical-align: bottom; background-color: #333333; color: white;" rowspan="12">
                <div class="calendarvertical l2years" style="color: white">12-летний цикл 1.</div>
             </td>
             <td class="calendartable bottomspace" style="vertical-align: bottom; background-color: #333333; color: white;" rowspan="4">
                <div class="calendarvertical fouryears">4 год. 1</div>
             </td>
             <td class="calendartable" style="text-align: center; background-color: #333333; color: white;">
                &#x2116; 1. 
             </td>
             <td class="calendartable" style="text-align: center; background-color: #333333; color: white;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" style="text-align: center; background-color: #333333; color: white;">
                &#x2116; 2. 
             </td>
             <td class="calendartable" style="text-align: center; background-color: #333333; color: white;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" style="text-align: center; background-color: #333333; color: white;">
                &#x2116; 3. 
             </td>
             <td class="calendartable" style="text-align: center; background-color: #333333; color: white;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" 
                 style="text-align: center; background-color: black; color: white; font-weight: bold;">
                &#x2116; 4.
             </td>
             <td class="calendartable" 
                 style="text-align: center; background-color: black; color: white; font-weight: bold;">
                Високосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable bottomspace" style="vertical-align: bottom; background-color: #333333; color: white;" rowspan="4">
                <div class="calendarvertical fouryears">4 год. 2</div>
             </td>
             <td class="calendartable" style="text-align: center; background-color: #333333; color: white;">
                &#x2116; 5.
             </td>
             <td class="calendartable" style="text-align: center; background-color: #333333; color: white;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" style="text-align: center; background-color: #333333; color: white;">
                &#x2116; 6.
             </td>
             <td class="calendartable" style="text-align: center; background-color: #333333; color: white;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" style="text-align: center; background-color: #333333; color: white;">
                &#x2116; 7.
             </td>
             <td class="calendartable" style="text-align: center; background-color: #333333; color: white;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" 
                 style="text-align: center; background-color: black; color: white; font-weight: bold;">
                &#x2116; 8.
             </td>
             <td class="calendartable" 
                 style="text-align: center; background-color: black; color: white; font-weight: bold;">
                Високосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable bottomspace" style="vertical-align: bottom; background-color: #333333; color: white;" rowspan="4">
                <div class="calendarvertical fouryears">4 год. 3</div>
             </td>
             <td class="calendartable" style="text-align: center; background-color: #333333; color: white;">
                &#x2116; 9.
             </td>
             <td class="calendartable" style="text-align: center; background-color: #333333; color: white;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" style="text-align: center; background-color: #333333; color: white;">
                &#x2116; 10;
             </td>
             <td class="calendartable" style="text-align: center; background-color: #333333; color: white;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" style="text-align: center; background-color: #333333; color: white;">
                &#x2116; 11;
             </td>
             <td class="calendartable" style="text-align: center; background-color: #333333; color: white;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" 
                 style="text-align: center; background-color: black; color: white; font-weight: bold;">
                &#x2116; 12.
             </td>
             <td class="calendartable" 
                 style="text-align: center; background-color: black; color: white; font-weight: bold;">
                Високосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable bottomspace" style="vertical-align: bottom; background-color: #FF7777;" rowspan="12">
                <div class="calendarvertical coloryears">К Р А С Н О Е</div>
             </td>
             <td class="calendartable bottomspace" style="vertical-align: bottom; background-color: #FF7777;" rowspan="12">
                <div class="calendarvertical l2years">12-летний цикл 2.</div>
             </td>
             <td class="calendartable bottomspace" style="vertical-align: bottom; background-color: #FF7777" rowspan="4">
                <div class="calendarvertical fouryears">4 год. 4</div>
             </td>
             <td class="calendartable" style="text-align: center; background-color: #FF7777;">
                &#x2116; 13.
             </td>
             <td class="calendartable" style="text-align: center; background-color: #FF7777;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" style="text-align: center; background-color: #FF7777;">
                &#x2116; 14.
             </td>
             <td class="calendartable" style="text-align: center; background-color: #FF7777;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" style="text-align: center; background-color: #FF7777;">
                &#x2116; 15.
             </td>
             <td class="calendartable" style="text-align: center; background-color: #FF7777;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" 
                 style="text-align: center; background-color: red; font-weight: bold;">
                &#x2116; 16.
             </td>
             <td class="calendartable" 
                 style="text-align: center; background-color: red; font-weight: bold;">
                Високосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable bottomspace" style="vertical-align: bottom; background-color: #FF7777;" rowspan="4">
                <div class="calendarvertical fouryears">4 год. 5</div>
             </td>
             <td class="calendartable" style="text-align: center; background-color: #FF7777;">
                &#x2116; 17.
             </td>
             <td class="calendartable" style="text-align: center; background-color: #FF7777;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" style="text-align: center; background-color: #FF7777;">
                &#x2116; 18.
             </td>
             <td class="calendartable" style="text-align: center; background-color: #FF7777;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" style="text-align: center; background-color: #FF7777;">
                &#x2116; 19.
             </td>
             <td class="calendartable" style="text-align: center; background-color: #FF7777;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" 
                 style="text-align: center; background-color: red; font-weight: bold;">
                &#x2116; 20.
             </td>
             <td class="calendartable" 
                 style="text-align: center; background-color: red; font-weight: bold;">
                Високосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable bottomspace" style="vertical-align: bottom; background-color: #FF7777;" rowspan="4">
                <div class="calendarvertical fouryears">4 год. 6</div>
             </td>
             <td class="calendartable" style="text-align: center; background-color: #FF7777;">
                &#x2116; 21.
             </td>
             <td class="calendartable" style="text-align: center; background-color: #FF7777;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" style="text-align: center; background-color: #FF7777;">
                &#x2116; 22.
             </td>
             <td class="calendartable" style="text-align: center; background-color: #FF7777;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" style="text-align: center; background-color: #FF7777;">
                &#x2116; 23.
             </td>
             <td class="calendartable" style="text-align: center; background-color: #FF7777;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" 
                 style="text-align: center; background-color: red; font-weight: bold;">
                &#x2116; 24.
             </td>
             <td class="calendartable" 
                 style="text-align: center; background-color: red; font-weight: bold;">
                Високосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable bottomspace" style="vertical-align: bottom; background-color: #FFFF77;" rowspan="12">
                <div class="calendarvertical coloryears">Ж Ё Л Т О</div>
             </td>
             <td class="calendartable bottomspace" style="vertical-align: bottom; background-color: #FFFF77;" rowspan="12">
                <div class="calendarvertical l2years">12 годишен цикъл 3.</div>
             </td>
             <td class="calendartable bottomspace" style="vertical-align: bottom; background-color: #FFFF77;" rowspan="4">
                <div class="calendarvertical fouryears">4 год. 7</div>
             </td>
             <td class="calendartable" style="text-align: center; background-color: #FFFF77;">
                &#x2116; 25.
             </td>
             <td class="calendartable" style="text-align: center; background-color: #FFFF77;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" style="text-align: center; background-color: #FFFF77;">
                &#x2116; 26.
             </td>
             <td class="calendartable" style="text-align: center; background-color: #FFFF77;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" style="text-align: center; background-color: #FFFF77;">
                &#x2116; 27.
             </td>
             <td class="calendartable" style="text-align: center; background-color: #FFFF77;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" 
                 style="text-align: center; background-color: yellow; font-weight: bold;">
                &#x2116; 28.
             </td>
             <td class="calendartable" 
                 style="text-align: center; background-color: yellow; font-weight: bold;">
                Високосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable bottomspace" style="vertical-align: bottom; background-color: #FFFF77;" rowspan="4">
                <div class="calendarvertical fouryears">4 год. 8</div>
             </td>
             <td class="calendartable" style="text-align: center; background-color: #FFFF77;">
                &#x2116; 29.
             </td>
             <td class="calendartable" style="text-align: center; background-color: #FFFF77;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" style="text-align: center; background-color: #FFFF77;">
                &#x2116; 30.
             </td>
             <td class="calendartable" style="text-align: center; background-color: #FFFF77;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" style="text-align: center; background-color: #FFFF77;">
                &#x2116; 31.
             </td>
             <td class="calendartable" style="text-align: center; background-color: #FFFF77;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" 
                 style="text-align: center; background-color: yellow; font-weight: bold;">
                &#x2116; 32.
             </td>
             <td class="calendartable" 
                 style="text-align: center; background-color: yellow; font-weight: bold;">
                Високосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable bottomspace" style="vertical-align: bottom; background-color: #FFFF77;" rowspan="4">
                <div class="calendarvertical fouryears">4 год. 9</div>
             </td>
             <td class="calendartable" style="text-align: center; background-color: #FFFF77;">
                &#x2116; 33.
             </td>
             <td class="calendartable" style="text-align: center; background-color: #FFFF77;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" style="text-align: center; background-color: #FFFF77;">
                &#x2116; 34.
             </td>
             <td class="calendartable" style="text-align: center; background-color: #FFFF77;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" style="text-align: center; background-color: #FFFF77;">
                &#x2116; 35.
             </td>
             <td class="calendartable" style="text-align: center; background-color: #FFFF77;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" 
                 style="text-align: center; background-color: yellow; font-weight: bold;">
                &#x2116; 36.
             </td>
             <td class="calendartable" 
                 style="text-align: center; background-color: yellow; font-weight: bold;">
                Високосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable bottomspace" style="vertical-align: bottom; background-color: lightblue;" rowspan="12">
                <div class="calendarvertical coloryears">С И Н Е Е</div>
             </td>
             <td class="calendartable bottomspace" style="vertical-align: bottom; background-color: lightblue;" rowspan="12">
                <div class="calendarvertical l2years">12-летний цикл 4.</div>
             </td>
             <td class="calendartable bottomspace" style="vertical-align: bottom; background-color: lightblue;" rowspan="4">
                <div class="calendarvertical fouryears">4 год. 10</div>
             </td>
             <td class="calendartable" style="text-align: center; background-color: lightblue;">
                &#x2116; 37.
             </td>
             <td class="calendartable" style="text-align: center; background-color: lightblue;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" style="text-align: center; background-color: lightblue;">
                &#x2116; 38.
             </td>
             <td class="calendartable" style="text-align: center; background-color: lightblue;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" style="text-align: center; background-color: lightblue;">
                &#x2116; 39.
             </td>
             <td class="calendartable" style="text-align: center; background-color: lightblue;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" 
                 style="text-align: center; background-color: blue; font-weight: bold;">
                &#x2116; 40.
             </td>
             <td class="calendartable" 
                 style="text-align: center; background-color: blue; font-weight: bold;">
                Високосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable bottomspace" style="vertical-align: bottom; background-color: lightblue;" rowspan="4">
                <div class="calendarvertical fouryears">4 год. 11</div>
             </td>
             <td class="calendartable" style="text-align: center; background-color: lightblue;">
                &#x2116; 41.
             </td>
             <td class="calendartable" style="text-align: center; background-color: lightblue;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" style="text-align: center; background-color: lightblue;">
                &#x2116; 42.
             </td>
             <td class="calendartable" style="text-align: center; background-color: lightblue;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" style="text-align: center; background-color: lightblue;">
                &#x2116; 43.
             </td>
             <td class="calendartable" style="text-align: center; background-color: lightblue;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" 
                 style="text-align: center; background-color: blue; font-weight: bold;">
                &#x2116; 44.
             </td>
             <td class="calendartable" 
                 style="text-align: center; background-color: blue; font-weight: bold;">
                Високосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable bottomspace" style="vertical-align: bottom; background-color: lightblue;" rowspan="4">
                <div class="calendarvertical fouryears">4 год. 12</div>
             </td>
             <td class="calendartable" style="text-align: center; background-color: lightblue;">
                &#x2116; 45.
             </td>
             <td class="calendartable" style="text-align: center; background-color: lightblue;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" style="text-align: center; background-color: lightblue;">
                &#x2116; 46.
             </td>
             <td class="calendartable" style="text-align: center; background-color: lightblue;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" style="text-align: center; background-color: lightblue;">
                &#x2116; 47.
             </td>
             <td class="calendartable" style="text-align: center; background-color: lightblue;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" 
                 style="text-align: center; background-color: blue; font-weight: bold;">
                &#x2116; 48.
             </td>
             <td class="calendartable" 
                 style="text-align: center; background-color: blue; font-weight: bold;">
                Високосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable bottomspace" style="vertical-align: bottom; background-color: #DDDDDD;" rowspan="12">
                <div class="calendarvertical coloryears">Б Е Л О Е</div>
             </td>
             <td class="calendartable bottomspace" style="vertical-align: bottom; background-color: #DDDDDD;" rowspan="12">
                <div class="calendarvertical l2years">12-летний цикл 5.</div>
             </td>
             <td class="calendartable bottomspace" style="vertical-align: bottom; background-color: #DDDDDD;" rowspan="4">
                <div class="calendarvertical fouryears">4 год. 13</div>
             </td>
             <td class="calendartable" style="text-align: center; background-color: #DDDDDD">
                &#x2116; 49.
             </td>
             <td class="calendartable" style="text-align: center; background-color: #DDDDDD">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" style="text-align: center; background-color: #DDDDDD">
                &#x2116; 50.
             </td>
             <td class="calendartable" style="text-align: center; background-color: #DDDDDD">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" style="text-align: center; background-color: #DDDDDD">
                &#x2116; 51.
             </td>
             <td class="calendartable" style="text-align: center; background-color: #DDDDDD">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" 
                 style="text-align: center; background-color: white; font-weight: bold;">
                &#x2116; 52.
             </td>
             <td class="calendartable" 
                 style="text-align: center; background-color: white; font-weight: bold;">
                Високосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable bottomspace" style="vertical-align: bottom; background-color: #DDDDDD;" rowspan="4">
                <div class="calendarvertical fouryears">4 год. 14</div>
             </td>
             <td class="calendartable" style="text-align: center; background-color: #DDDDDD;">
                &#x2116; 53.
             </td>
             <td class="calendartable" style="text-align: center; background-color: #DDDDDD;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" style="text-align: center; background-color: #DDDDDD;">
                &#x2116; 54.
             </td>
             <td class="calendartable" style="text-align: center; background-color: #DDDDDD;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" style="text-align: center; background-color: #DDDDDD;">
                &#x2116; 55.
             </td>
             <td class="calendartable" style="text-align: center; background-color: #DDDDDD;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" 
                 style="text-align: center; background-color: white; font-weight: bold;">
                &#x2116; 56.
             </td>
             <td class="calendartable" 
                 style="text-align: center; background-color: white; font-weight: bold;">
                Високосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable bottomspace" style="vertical-align: bottom; background-color: #DDDDDD;" rowspan="4">
                <div class="calendarvertical fouryears">4 год. 15</div>
             </td>
             <td class="calendartable" style="text-align: center; background-color: #DDDDDD;">
                &#x2116; 57.
             </td>
             <td class="calendartable" style="text-align: center; background-color: #DDDDDD;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" style="text-align: center; background-color: #DDDDDD;">
                &#x2116; 58.
             </td>
             <td class="calendartable" style="text-align: center; background-color: #DDDDDD;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" style="text-align: center; background-color: #DDDDDD;">
                &#x2116; 59.
             </td>
             <td class="calendartable" style="text-align: center; background-color: #DDDDDD;">
                Невисокосный год
             </td>
          </tr>
          <tr>
             <td class="calendartable" style="text-align: center; background-color: #DDDDDD;">
                &#x2116; 60.
             </td>
             <td class="calendartable" style="text-align: center; background-color: #DDDDDD;">
                Невисокосный год
             </td>
          </tr>
     </table>
  </td>
</tr>
</table>
<br/>
Единственное различие между високосным звёздным днём и невисокосным звёздным днём 
заключается в последнем, 60<sup>-м</sup> году. 
В високосном звёздном дне он високосный, а в невисокосном — нет.<br/>

Каждому двенадцатилетнему периоду присвоен определённый элемент, 
а также соответствующие ему цвет и направление. Пять элементов:
<br/><br/>
<table style="border-collapse: collapse; margin-left: 20px;">
  <tr>
     <td class="calendartdrightseparator">&nbsp;</td>
     <td class="calendartable" style="text-align: center">ЭЛЕМЕНТ</td>
     <td class="calendartable" style="text-align: center">ЦВЕТ</td>
     <td class="calendartable" style="text-align: center">НАПРАВЛЕНИЕ</td>
  </tr>
  <tr class="calendartable">
     <td class="calendartable" style="text-align: left; background-color: black; color: white;">1.</td>
     <td class="calendartable" style="text-align: left; background-color: black; color: white;">ВОДА</td>
     <td class="calendartable" style="text-align: left; background-color: black; color: white;">ЧЁРНОЕ</td>
     <td class="calendartable" style="text-align: left; background-color: black; color: white;">ЦЕНТР</td>
  </tr>
  <tr class="calendartable">
     <td class="calendartable" style="text-align: left; background-color: red;">2.</td>
     <td class="calendartable" style="text-align: left; background-color: red;">ОГОНЬ</td>
     <td class="calendartable" style="text-align: left; background-color: red;">КРАСНОЕ</td>
     <td class="calendartable" style="text-align: left; background-color: red;">ЮГ</td>
  </tr>
  <tr class="calendartable">
     <td class="calendartable" style="text-align: left; background-color: yellow;">3.</td>
     <td class="calendartable" style="text-align: left; background-color: yellow;">ЗЕМЛЯ</td>
     <td class="calendartable" style="text-align: left; background-color: yellow;">ЖЁЛТОЕ</td>
     <td class="calendartable" style="text-align: left; background-color: yellow;">ЗАПАД</td>
  </tr>
  <tr class="calendartable">
     <td class="calendartable" style="text-align: left; background-color: blue;">4.</td>
     <td class="calendartable" style="text-align: left; background-color: blue;">ДЕРЕВО</td>
     <td class="calendartable" style="text-align: left; background-color: blue;">СИНЕЕ</td>
     <td class="calendartable" style="text-align: left; background-color: blue;">СЕВЕР</td>
  </tr>
  <tr class="calendartable">
     <td class="calendartable" style="text-align: left; background-color: white;">5.</td>
     <td class="calendartable" style="text-align: left; background-color: white;">МЕТАЛЛ</td>
     <td class="calendartable" style="text-align: left; background-color: white;">БЕЛОЕ</td>
     <td class="calendartable" style="text-align: left; background-color: white;">ВОСТОК</td>
  </tr>
</table>
<br/>
Каждый из пять 12-летних периодов, составляющих сидерические сутки, является либо мужским, либо женским, чередуясь в последовательности.<br/> 
Сидерические сутки, начинающиеся с мужского 12-летнего периода, будут называться мужскими, а начинающиеся с женского 12-летнего периода — женскими.
В течение двух последовательных сидерических суток (120 лет) встречаются все возможные комбинации элемента, пола и животного.
Таким образом, комбинация элемента, пола и животного может использоваться для датировки в пределах 120-летнего периода.
<br/><br/>
<table style="border-collapse: collapse; margin-left: 20px;">
  <tr>
     <td class="calendartdrightseparator">&nbsp;</td>
     <td class="calendartdrightseparator">&nbsp;</td>
     <td class="calendartable" style="text-align: left;">ЭЛЕМЕНТ</td>
     <td class="calendartable" style="text-align: left;">ПОЛ</td>
     <td class="calendartable" style="text-align: left;" colspan="12">ГОДЫ</td>
  </tr>
  <tr class="calendartable">
     <td class="calendartable" style="vertical-align: bottom;" rowspan="5">
        <div class="calendarvertical starday">М. Зв. День</div>
     </td>
     <td class="calendartable" style="text-align: right; background-color: black; color: white;">I.</td>
     <td class="calendartable" style="text-align: left; background-color: black; color: white;">ВОДА</td>
     <td class="calendartable" style="text-align: left; background-color: black; color: white;">МУЖСКОЙ</td>
     <td class="calendartable" style="text-align: right; background-color: black; color: white;">1</td>
     <td class="calendartable" style="text-align: right; background-color: black; color: white;">2</td>
     <td class="calendartable" style="text-align: right; background-color: black; color: white;">3</td>
     <td class="calendartable" style="text-align: right; background-color: black; color: white;">4</td>
     <td class="calendartable" style="text-align: right; background-color: black; color: white;">5</td>
     <td class="calendartable" style="text-align: right; background-color: black; color: white;">6</td>
     <td class="calendartable" style="text-align: right; background-color: black; color: white;">7</td>
     <td class="calendartable" style="text-align: right; background-color: black; color: white;">8</td>
     <td class="calendartable" style="text-align: right; background-color: black; color: white;">9</td>
     <td class="calendartable" style="text-align: right; background-color: black; color: white;">10</td>
     <td class="calendartable" style="text-align: right; background-color: black; color: white;">11</td>
     <td class="calendartable" style="text-align: right; background-color: black; color: white;">12</td>
  </tr>
  <tr class="calendartable">
     <td class="calendartable" style="text-align: right; background-color: red;">II.</td>
     <td class="calendartable" style="text-align: left; background-color: red;">ОГОНЬ</td>
     <td class="calendartable" style="text-align: left; background-color: red;">ЖЕНСКИЙ</td>
     <td class="calendartable" style="text-align: right; background-color: red;">13</td>
     <td class="calendartable" style="text-align: right; background-color: red;">14</td>
     <td class="calendartable" style="text-align: right; background-color: red;">15</td>
     <td class="calendartable" style="text-align: right; background-color: red;">16</td>
     <td class="calendartable" style="text-align: right; background-color: red;">17</td>
     <td class="calendartable" style="text-align: right; background-color: red;">18</td>
     <td class="calendartable" style="text-align: right; background-color: red;">19</td>
     <td class="calendartable" style="text-align: right; background-color: red;">20</td>
     <td class="calendartable" style="text-align: right; background-color: red;">21</td>
     <td class="calendartable" style="text-align: right; background-color: red;">22</td>
     <td class="calendartable" style="text-align: right; background-color: red;">23</td>
     <td class="calendartable" style="text-align: right; background-color: red;">24</td>
  </tr>
  <tr class="calendartable">
     <td class="calendartable" style="text-align: right; background-color: yellow;">III.</td>
     <td class="calendartable" style="text-align: left; background-color: yellow;">ЗЕМЛЯ</td>
     <td class="calendartable" style="text-align: left; background-color: yellow;">МУЖСКОЙ</td>
     <td class="calendartable" style="text-align: right; background-color: yellow;">25</td>
     <td class="calendartable" style="text-align: right; background-color: yellow;">26</td>
     <td class="calendartable" style="text-align: right; background-color: yellow;">27</td>
     <td class="calendartable" style="text-align: right; background-color: yellow;">28</td>
     <td class="calendartable" style="text-align: right; background-color: yellow;">29</td>
     <td class="calendartable" style="text-align: right; background-color: yellow;">30</td>
     <td class="calendartable" style="text-align: right; background-color: yellow;">31</td>
     <td class="calendartable" style="text-align: right; background-color: yellow;">32</td>
     <td class="calendartable" style="text-align: right; background-color: yellow;">33</td>
     <td class="calendartable" style="text-align: right; background-color: yellow;">34</td>
     <td class="calendartable" style="text-align: right; background-color: yellow;">35</td>
     <td class="calendartable" style="text-align: right; background-color: yellow;">36</td>
  </tr>
  <tr class="calendartable">
     <td class="calendartable" style="text-align: right; background-color: blue;">IV.</td>
     <td class="calendartable" style="text-align: left; background-color: blue;">ДЕРЕВО</td>
     <td class="calendartable" style="text-align: left; background-color: blue;">ЖЕНСКИЙ</td>
     <td class="calendartable" style="text-align: right; background-color: blue;">37</td>
     <td class="calendartable" style="text-align: right; background-color: blue;">38</td>
     <td class="calendartable" style="text-align: right; background-color: blue;">39</td>
     <td class="calendartable" style="text-align: right; background-color: blue;">40</td>
     <td class="calendartable" style="text-align: right; background-color: blue;">41</td>
     <td class="calendartable" style="text-align: right; background-color: blue;">42</td>
     <td class="calendartable" style="text-align: right; background-color: blue;">43</td>
     <td class="calendartable" style="text-align: right; background-color: blue;">44</td>
     <td class="calendartable" style="text-align: right; background-color: blue;">45</td>
     <td class="calendartable" style="text-align: right; background-color: blue;">46</td>
     <td class="calendartable" style="text-align: right; background-color: blue;">47</td>
     <td class="calendartable" style="text-align: right; background-color: blue;">48</td>
  </tr>
  <tr class="calendartable">
     <td class="calendartable" style="text-align: right; background-color: white;">V.</td>
     <td class="calendartable" style="text-align: left; background-color: white;">МЕТАЛЛ</td>
     <td class="calendartable" style="text-align: left; background-color: white;">МУЖСКОЙ</td>
     <td class="calendartable" style="text-align: right; background-color: white;">49</td>
     <td class="calendartable" style="text-align: right; background-color: white;">50</td>
     <td class="calendartable" style="text-align: right; background-color: white;">51</td>
     <td class="calendartable" style="text-align: right; background-color: white;">52</td>
     <td class="calendartable" style="text-align: right; background-color: white;">53</td>
     <td class="calendartable" style="text-align: right; background-color: white;">54</td>
     <td class="calendartable" style="text-align: right; background-color: white;">55</td>
     <td class="calendartable" style="text-align: right; background-color: white;">56</td>
     <td class="calendartable" style="text-align: right; background-color: white;">57</td>
     <td class="calendartable" style="text-align: right; background-color: white;">58</td>
     <td class="calendartable" style="text-align: right; background-color: white;">59</td>
     <td class="calendartable" style="text-align: right; background-color: white;">60</td>
  </tr>
  <tr class="calendartable">
     <td class="calendartable" style="vertical-align: bottom;" rowspan="5">
        <div class="calendarvertical starday">Ж. Зв. День</div>
     </td>
     <td class="calendartable" style="text-align: right; background-color: black; color: white;">VI.</td>
     <td class="calendartable" style="text-align: left; background-color: black; color: white;">ВОДА</td>
     <td class="calendartable" style="text-align: left; background-color: black; color: white;">ЖЕНСКИЙ</td>
     <td class="calendartable" style="text-align: right; background-color: black; color: white;">61</td>
     <td class="calendartable" style="text-align: right; background-color: black; color: white;">62</td>
     <td class="calendartable" style="text-align: right; background-color: black; color: white;">63</td>
     <td class="calendartable" style="text-align: right; background-color: black; color: white;">64</td>
     <td class="calendartable" style="text-align: right; background-color: black; color: white;">65</td>
     <td class="calendartable" style="text-align: right; background-color: black; color: white;">66</td>
     <td class="calendartable" style="text-align: right; background-color: black; color: white;">67</td>
     <td class="calendartable" style="text-align: right; background-color: black; color: white;">68</td>
     <td class="calendartable" style="text-align: right; background-color: black; color: white;">69</td>
     <td class="calendartable" style="text-align: right; background-color: black; color: white;">70</td>
     <td class="calendartable" style="text-align: right; background-color: black; color: white;">71</td>
     <td class="calendartable" style="text-align: right; background-color: black; color: white;">72</td>
  </tr>
  <tr class="calendartable">
     <td class="calendartable" style="text-align: right; background-color: red;">VII.</td>
     <td class="calendartable" style="text-align: left; background-color: red;">ОГОНЬ</td>
     <td class="calendartable" style="text-align: left; background-color: red;">МУЖСКОЙ</td>
     <td class="calendartable" style="text-align: right; background-color: red;">73</td>
     <td class="calendartable" style="text-align: right; background-color: red;">74</td>
     <td class="calendartable" style="text-align: right; background-color: red;">75</td>
     <td class="calendartable" style="text-align: right; background-color: red;">76</td>
     <td class="calendartable" style="text-align: right; background-color: red;">77</td>
     <td class="calendartable" style="text-align: right; background-color: red;">78</td>
     <td class="calendartable" style="text-align: right; background-color: red;">79</td>
     <td class="calendartable" style="text-align: right; background-color: red;">80</td>
     <td class="calendartable" style="text-align: right; background-color: red;">81</td>
     <td class="calendartable" style="text-align: right; background-color: red;">82</td>
     <td class="calendartable" style="text-align: right; background-color: red;">83</td>
     <td class="calendartable" style="text-align: right; background-color: red;">84</td>
  </tr>
  <tr class="calendartable">
     <td class="calendartable" style="text-align: right; background-color: yellow;">VIII.</td>
     <td class="calendartable" style="text-align: left; background-color: yellow;">ЗЕМЛЯ</td>
     <td class="calendartable" style="text-align: left; background-color: yellow;">ЖЕНСКИЙ</td>
     <td class="calendartable" style="text-align: right; background-color: yellow;">85</td>
     <td class="calendartable" style="text-align: right; background-color: yellow;">86</td>
     <td class="calendartable" style="text-align: right; background-color: yellow;">87</td>
     <td class="calendartable" style="text-align: right; background-color: yellow;">88</td>
     <td class="calendartable" style="text-align: right; background-color: yellow;">89</td>
     <td class="calendartable" style="text-align: right; background-color: yellow;">90</td>
     <td class="calendartable" style="text-align: right; background-color: yellow;">91</td>
     <td class="calendartable" style="text-align: right; background-color: yellow;">92</td>
     <td class="calendartable" style="text-align: right; background-color: yellow;">93</td>
     <td class="calendartable" style="text-align: right; background-color: yellow;">94</td>
     <td class="calendartable" style="text-align: right; background-color: yellow;">95</td>
     <td class="calendartable" style="text-align: right; background-color: yellow;">96</td>
  </tr>
  <tr class="calendartable">
     <td class="calendartable" style="text-align: right; background-color: blue;">IX.</td>
     <td class="calendartable" style="text-align: left; background-color: blue;">ДЕРЕВО</td>
     <td class="calendartable" style="text-align: left; background-color: blue;">МУЖСКОЙ</td>
     <td class="calendartable" style="text-align: right; background-color: blue;">97</td>
     <td class="calendartable" style="text-align: right; background-color: blue;">98</td>
     <td class="calendartable" style="text-align: right; background-color: blue;">99</td>
     <td class="calendartable" style="text-align: right; background-color: blue;">100</td>
     <td class="calendartable" style="text-align: right; background-color: blue;">101</td>
     <td class="calendartable" style="text-align: right; background-color: blue;">102</td>
     <td class="calendartable" style="text-align: right; background-color: blue;">103</td>
     <td class="calendartable" style="text-align: right; background-color: blue;">104</td>
     <td class="calendartable" style="text-align: right; background-color: blue;">105</td>
     <td class="calendartable" style="text-align: right; background-color: blue;">106</td>
     <td class="calendartable" style="text-align: right; background-color: blue;">107</td>
     <td class="calendartable" style="text-align: right; background-color: blue;">108</td>
  </tr>
  <tr class="calendartable">
     <td class="calendartable" style="text-align: right; background-color: white;">X.</td>
     <td class="calendartable" style="text-align: left; background-color: white;">МЕТАЛЛ</td>
     <td class="calendartable" style="text-align: left; background-color: white;">ЖЕНСКИЙ</td>
     <td class="calendartable" style="text-align: right; background-color: white;">109</td>
     <td class="calendartable" style="text-align: right; background-color: white;">110</td>
     <td class="calendartable" style="text-align: right; background-color: white;">111</td>
     <td class="calendartable" style="text-align: right; background-color: white;">112</td>
     <td class="calendartable" style="text-align: right; background-color: white;">113</td>
     <td class="calendartable" style="text-align: right; background-color: white;">114</td>
     <td class="calendartable" style="text-align: right; background-color: white;">115</td>
     <td class="calendartable" style="text-align: right; background-color: white;">116</td>
     <td class="calendartable" style="text-align: right; background-color: white;">117</td>
     <td class="calendartable" style="text-align: right; background-color: white;">118</td>
     <td class="calendartable" style="text-align: right; background-color: white;">119</td>
     <td class="calendartable" style="text-align: right; background-color: white;">120</td>
  </tr>
</table>
<br/>
<br/>
<h4><a name="420g">Четыреста двадцать лет (звёздная неделя)</a></h4>
Като групираме 7 звездни дена (всеки от по 60 земни години) получаваме един период от 420 години, който наричаме звездна седмица.
Във всяка седмица - първият, третият и петият звезден ден са невисокосни, а втори, четвърти и шести са високосни.
Седмият звезден ден по принцип е също Високосный, но при нужда от допълнителна корекция на календара се заменя с Невисокосный.
Звездна седмица при която последният звезден ден е Невисокосный, ще наричаме невисокосна звездна седмица, а такава при която последняят звезден ден е Високосный, ще наричаме високосна:<br/><br/>

<table>
<tr>
  <td style="text-align: center;">
     <table border="0" style="margin: 10px; border: 10px;">
          <tr>
             <td class="calendartable" style="border-width: 0px;" colspan="3">
               &nbsp;
             </td>
             <td class="calendartable" style="vertical-align: bottom;">
                 <div class="calendarvertical god">
                    лет 
                 </div>
             </td>
             <td class="calendartable" style="vertical-align: bottom;">
                 <div class="calendarvertical dni">
                    дня 
                 </div>
             </td>
          </tr>
          <tr>
             <td class="calendartable" style="vertical-align: bottom; border-width: 0px; padding-right: 12px;" rowspan="7">
                 <div class="calendarvertical starweek">
                    Високос. Зв. Седмица
                 </div>
             </td>
             <td class="calendartable">
                1. 
             </td>
             <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: center; font-weight: normal">
                Невисокосный звезден ден
             </td>
             <td class="calendartable">
                60 
             </td>
             <td class="calendartable">
                <nobr>21 914</nobr>
             </td>
          </tr>
          <tr>
             <td class="calendartable">
                2. 
             </td>
             <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: center; font-weight: bold">
                Високосный звезден ден
             </td>
             <td class="calendartable">
                60 
             </td>
             <td class="calendartable">
                <nobr>21 915</nobr>
             </td>
          </tr>
          <tr>
             <td class="calendartable">
                3. 
             </td>
             <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: center; font-weight: normal">
                Невисокосный звезден ден
             </td>
             <td class="calendartable">
                60 
             </td>
             <td class="calendartable">
                <nobr>21 914</nobr>
             </td>
          </tr>
          <tr>
             <td class="calendartable">
                4. 
             </td>
             <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: center; font-weight: bold">
                Високосный звезден ден
             </td>
             <td class="calendartable">
                60 
             </td>
             <td class="calendartable">
                <nobr>21 915</nobr>
             </td>
          </tr>
          <tr>
             <td class="calendartable">
                5. 
             </td>
             <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: center; font-weight: normal">
                Невисокосный звезден ден
             </td>
             <td class="calendartable">
                60 
             </td>
             <td class="calendartable">
                <nobr>21 914</nobr>
             </td>
          </tr>
          <tr>
             <td class="calendartable">
                6. 
             </td>
             <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: center; font-weight: bold">
                Високосный звезден ден
             </td>
             <td class="calendartable">
                60 
             </td>
             <td class="calendartable">
                <nobr>21 915</nobr>
             </td>
          </tr> 
          <tr>
             <td class="calendartable">
                7. 
             </td>
             <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: center; font-weight: bold">
                Високосный звезден ден
             </td>
             <td class="calendartable">
                60 
             </td>
             <td class="calendartable">
                <nobr>21 915</nobr>
             </td>
          </tr>
          <tr>
             <td class="calendartable" style="border-width: 0px;" colspan="3">
                итого: 
             </td>
             <td class="calendartable">
                420 
             </td>
             <td class="calendartable">
                <nobr>153 402</nobr>
             </td>
          </tr>
     </table>
  </td>
  <td style="text-align: center;">
     <table border="0" style="margin: 10px; border: 10px;">
          <tr>
             <td class="calendartable" style="border-width: 0px;" colspan="3">
               &nbsp;
             </td>
             <td class="calendartable" style="vertical-align: bottom;">
                 <div class="calendarvertical god">
                    лет 
                 </div>
             </td>
             <td class="calendartable" style="vertical-align: bottom;">
                 <div class="calendarvertical dni">
                    дня 
                 </div>
             </td>
          </tr>
          <tr>
             <td class="calendartable" style="vertical-align: bottom; border-width: 0px; padding-left: 12px; padding-right: 12px;" rowspan="7">
                 <div class="calendarvertical starweek">
                    Невисок. Зв. Седмица
                 </div>
             </td>
             <td class="calendartable">
                1. 
             </td>
             <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: center; font-weight: normal">
                Невисокосный звезден ден
             </td>
             <td class="calendartable">
                60 
             </td>
             <td class="calendartable">
                <nobr>21 914</nobr>
             </td>
          </tr>
          <tr>
             <td class="calendartable">
                2. 
             </td>
             <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: center; font-weight: bold">
                Високосный звезден ден
             </td>
             <td class="calendartable">
                60 
             </td>
             <td class="calendartable">
                <nobr>21 915</nobr>
             </td>
          </tr>
          <tr>
             <td class="calendartable">
                3. 
             </td>
             <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: center; font-weight: normal">
                Невисокосный звезден ден
             </td>
             <td class="calendartable">
                60 
             </td>
             <td class="calendartable">
                <nobr>21 914</nobr>
             </td>
          </tr>
          <tr>
             <td class="calendartable">
                4. 
             </td>
             <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: center; font-weight: bold">
                Високосный звезден ден
             </td>
             <td class="calendartable">
                60 
             </td>
             <td class="calendartable">
                <nobr>21 915</nobr>
             </td>
          </tr>
          <tr>
             <td class="calendartable">
                5. 
             </td>
             <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: center; font-weight: normal">
                Невисокосный звезден ден
             </td>
             <td class="calendartable">
                60 
             </td>
             <td class="calendartable">
                <nobr>21 914</nobr>
             </td>
          </tr>
          <tr>
             <td class="calendartable">
                6. 
             </td>
             <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: center; font-weight: bold">
                Високосный звезден ден
             </td>
             <td class="calendartable">
                60 
             </td>
             <td class="calendartable">
                <nobr>21 915</nobr>
             </td>
          </tr> 
          <tr>
             <td class="calendartable">
                7. 
             </td>
             <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: center; font-weight: normal">
                Невисокосный звезден ден
             </td>
             <td class="calendartable">
                60 
             </td>
             <td class="calendartable">
                <nobr>21 914</nobr>
             </td>
          </tr>
          <tr>
             <td class="calendartable" style="border-width: 0px;" colspan="3">
                итого: 
             </td>
             <td class="calendartable">
                420 
             </td>
             <td class="calendartable">
                <nobr>153 401</nobr>
             </td>
          </tr>
     </table>
  </td>
</tr>
</table>
<br/>
Някои изследователи наричат първият звезден ден - &#xab;звезден понеделник&#xbb;, вторият - &#xab;звезден вторник&#xbb; и т.н., а други започват от &#xab;звездна неделя&#xbb;. 
При всички положения обаче всяко подобно наименование има условен характер. В таблицата по-горе сме ги означили просто с номерата от 1 до 7.<br/>
Всяка звездна седмица се състои от 420 земни години. Разликата между високосна и невисокосна звездна седмица е само в това, че високосната седмица завършва на Високосный звезден ден, което от своя страна означава че 60 годишният звезден ден завършва на Високосный год.
Обратно, невисокосната звездна седмица завършва на Невисокосный звезден ден, което от своя страна означава, че 60 годишният звезден ден завършва на Невисокосный год. 
<br/>
<br/>
<h4><a name="1680g">Звёздный месяц</a></h4>
Подобно на земните седмици, всеки четири звездни седмици са групирани в един Звёздный месяц. Така един Звёздный месяц се равнява на 1 680 земни 
години. Звездният месец също може да е &#xab;Високосный&#xbb; или &#xab;Невисокосный&#xbb;. Ето каква е неговата структура в двата случая.
<br/>
<br/>
<table>
  <tr>
  <td style="text-align: center;">Високосный Звёздный месяц</td>
  <td style="text-align: center;">Невисокосный Звёздный месяц</td>
  </tr>
  <td style="text-align: center;">
     <table border="0" style="margin: 10px; border: 10px; border-collapse: collapse;">
          <tr>
            <td class="calendartdrightseparator">&nbsp;
            </td>
            <td class="calendartable" style="text-align: center; vertical-align: middle;" colspan="7">
                 Порядковый &#x2116;  зв. дня от зв. месец
            </td>
             <td class="calendartable" style="vertical-align: bottom;">
                 <div class="calendarvertical god">
                    лет 
                 </div>
             </td>
             <td class="calendartable" style="vertical-align: bottom;">
                 <div class="calendarvertical dni">
                    дня 
                 </div>
             </td>
          </tr>
          <tr class="calendartable">
             <td class="calendartable">
                Високосна зв. седмица
             </td>
             <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">
                1 
             </td>
             <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">
                2
             </td>
             <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">
                3 
             </td>
             <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">
                4 
             </td>
             <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">
                5 
             </td>
             <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">
                6 
             </td>
             <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">
                7 
             </td>
             <td class="calendartable">
                420 
             </td>
             <td class="calendartable">
                <nobr>153 402</nobr> 
             </td>
          </tr>
          <tr class="calendartable">
             <td class="calendartable" style="background-color: yellow;">
                <nobr>Невисокосна зв. седмица</nobr>
             </td>
             <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">
                8 
             </td>
             <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">
                9
             </td>
             <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">
                10 
             </td>
             <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">
                11
             </td>
             <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">
                12
             </td>
             <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">
                13
             </td>
             <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">
                14
             </td>
             <td class="calendartable">
                420 
             </td>
             <td class="calendartable">
                <nobr>153 401</nobr> 
             </td>
          </tr>
          <tr class="calendartable">
             <td class="calendartable">
                Високосна зв. седмица
             </td>
             <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">
                15 
             </td>
             <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">
                16
             </td>
             <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">
                17 
             </td>
             <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">
                18
             </td>
             <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">
                19
             </td>
             <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">
                20
             </td>
             <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">
                21
             </td>
             <td class="calendartable">
                420 
             </td>
             <td class="calendartable">
                <nobr>153 402</nobr> 
             </td>
          </tr>
          <tr class="calendartable">
             <td class="calendartable">
                Високосна зв. седмица
             </td>
             <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">
               22 
             </td>
             <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">
               23
             </td>
             <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">
                24 
             </td>
             <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">
                25
             </td>
             <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">
                26
             </td>
             <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">
                27
             </td>
             <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">
                28
             </td>
             <td class="calendartable">
                420 
             </td>
             <td class="calendartable">
                <nobr>153 402</nobr> 
             </td>
          </tr>
          <tr>
             <td class="calendartdrightseparator" style="text-align: right;" colspan="8">
                итого: 
             </td>
             <td class="calendartable" style="padding-left: 12px;">
                <nobr>1 680</nobr> 
             </td>
             <td class="calendartable">
                 <nobr>613 607</nobr> 
             </td>
          </tr>
     </table>
  </td>
  <td style="text-align: center;">
     <table border="0" style="margin: 10px; border: 10px; border-collapse: collapse;">
          <tr>
            <td class="calendartdrightseparator">&nbsp;
            </td>
            <td class="calendartable" style="text-align: center; vertical-align: middle;" colspan="7">
                 Порядковый &#x2116;  зв. дня от зв. месец
            </td>
             <td class="calendartable" style="vertical-align: bottom;">
                 <div class="calendarvertical god">
                    лет 
                 </div>
             </td>
             <td class="calendartable" style="vertical-align: bottom;">
                 <div class="calendarvertical dni">
                    дня 
                 </div>
             </td>
          </tr>
          <tr class="calendartable">
             <td class="calendartable">
                Високосна зв. седмица
             </td>
             <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">
                1 
             </td>
             <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">
                2
             </td>
             <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">
                3 
             </td>
             <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">
                4 
             </td>
             <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">
                5 
             </td>
             <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">
                6 
             </td>
             <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">
                7 
             </td>
             <td class="calendartable" style="padding-left: 12px;">
                420 
             </td>
             <td class="calendartable" style="padding-left: 12px;">
                <nobr>153 402</nobr> 
             </td>
          </tr>
          <tr class="calendartable">
             <td class="calendartable" style="background-color: yellow;">
                <nobr>Невисокосна зв. седмица</nobr>
             </td>
             <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">
                8 
             </td>
             <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">
                9
             </td>
             <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">
                10 
             </td>
             <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">
                11
             </td>
             <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">
                12
             </td>
             <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">
                13
             </td>
             <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">
                14
             </td>
             <td class="calendartable" style="padding-left: 12px;">
                420 
             </td>
             <td class="calendartable" style="padding-left: 12px;">
                <nobr>153 401</nobr> 
             </td>
          </tr>
          <tr class="calendartable">
             <td class="calendartable">
                Високосна зв. седмица
             </td>
             <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">
                15 
             </td>
             <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">
                16
             </td>
             <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">
                17 
             </td>
             <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">
                18
             </td>
             <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">
                19
             </td>
             <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">
                20
             </td>
             <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">
                21
             </td>
             <td class="calendartable" style="padding-left: 12px;">
                420 
             </td>
             <td class="calendartable" style="padding-left: 12px;">
                <nobr>153 402</nobr>
             </td>
          </tr>
          <tr class="calendartable">
             <td class="calendartable" style="background-color: yellow;">
                <nobr>Невисокосна зв. седмица</nobr>
             </td>
             <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">
               22 
             </td>
             <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">
               23
             </td>
             <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">
                24 
             </td>
             <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">
                25
             </td>
             <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">
                26
             </td>
             <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">
                27
             </td>
             <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">
                28
             </td>
             <td class="calendartable" style="padding-left: 12px;">
                420 
             </td>
             <td class="calendartable" style="padding-left: 12px;">
                <nobr>153 401</nobr> 
             </td>
          </tr>
          <tr>
             <td class="calendartdrightseparator" style="text-align: right;" colspan="8">
                итого: 
             </td>
             <td class="calendartable" style="padding-left: 12px;">
                <nobr>1 680</nobr> 
             </td>
             <td class="calendartable">
                 <nobr>613 606</nobr> 
             </td>
          </tr>
     </table>
  </td>
</tr>
</table>
<br/>
<br/>
<h4><a name="20160g">Звёздный год</a></h4>
Двенадцать звёздных месяцев образуют так называемый звёздный год. Звёздный год состоит ровно из <nobr>20 160</nobr> земных лет.
Шестой месяц звёздного года всегда является невисокосным. Остальные звёздные месяцы, кроме последнего, всегда являются високосными. Последний звёздный месяц, как правило, високосный, но может быть невисокосным, если требуется дополнительная календарная коррекция. Когда это происходит, смотри в описании звёздной эпохи.
<br/>
<br/>

<table border="0" style="margin: 10px; border: 10px;">
   <tr>
       <td colspan="3" style="text-align: center; font-weight: bold;">
            СТРУКТУРА ВИСОКОСНОГО ЗВЁЗДНОГО ГОДА<br/><br/>
       </td>
   </tr>
   <tr>
       <td>
           <table class="calendartable">
         <tr>
             <td class="calendartable" style="vertical-align: bottom;" rowspan="6"><div class="calendarvertical starmonth">Високосный</div></td>
             <td class="calendartable" colspan="7" style="text-align: center; font-weight: bold;">Звёздный месяц 1.</td>
         </tr>
         <tr>
             <td class="calendartable" colspan="7" style="text-align: center; font-weight: bold;">
                       Порядковый &#x2116;  зв. дня
                   </td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">1</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  2</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">3</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  4</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">5</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  6</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  7</td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">8</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  9</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">10</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  11</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">12</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  13</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">14</td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">15</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  16</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">17</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  18</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">19</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  20</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  21</td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">22</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  23</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">24</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  25</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">26</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  27</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  28</td>
         </tr>
     </table>
       </td>
       <td>
           <table class="calendartable">
         <tr>
             <td class="calendartable" style="vertical-align: bottom;" rowspan="6"><div class="calendarvertical starmonth">Високосный</div></td>
             <td class="calendartable" colspan="7" style="text-align: center; font-weight: bold;">Звёздный месяц 2.</td>
         </tr>
         <tr>
             <td class="calendartable" colspan="7" style="text-align: center; font-weight: bold;">
                       Порядковый &#x2116;  зв. дня
                   </td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">1</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  2</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">3</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  4</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">5</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  6</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  7</td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">8</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  9</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">10</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  11</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">12</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  13</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">14</td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">15</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  16</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">17</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  18</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">19</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  20</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  21</td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">22</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  23</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">24</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  25</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">26</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  27</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  28</td>
         </tr>
     </table>
       </td>
       <td>
           <table class="calendartable">
         <tr>
             <td class="calendartable" style="vertical-align: bottom;" rowspan="6"><div class="calendarvertical starmonth">Високосный</div></td>
             <td class="calendartable" colspan="7" style="text-align: center; font-weight: bold;">Звёздный месяц 3.</td>
         </tr>
         <tr>
             <td class="calendartable" colspan="7" style="text-align: center; font-weight: bold;">
                       Порядковый &#x2116;  зв. дня
                   </td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">1</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  2</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">3</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  4</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">5</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  6</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  7</td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">8</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  9</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">10</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  11</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">12</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  13</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">14</td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">15</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  16</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">17</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  18</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">19</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  20</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  21</td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">22</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  23</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">24</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  25</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">26</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  27</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  28</td>
         </tr>
     </table>
       </td>
   </tr>
   <tr>
       <td>
           <table class="calendartable">
         <tr>
             <td class="calendartable" style="vertical-align: bottom;" rowspan="6"><div class="calendarvertical starmonth">Високосный</div></td>
             <td class="calendartable" colspan="7" style="text-align: center; font-weight: bold;">Звёздный месяц 4.</td>
         </tr>
         <tr>
             <td class="calendartable" colspan="7" style="text-align: center; font-weight: bold;">
                       Порядковый &#x2116;  зв. дня
                   </td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">1</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  2</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">3</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  4</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">5</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  6</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  7</td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">8</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  9</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">10</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  11</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">12</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  13</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">14</td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">15</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  16</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">17</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  18</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">19</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  20</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  21</td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">22</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  23</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">24</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  25</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">26</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  27</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  28</td>
         </tr>
     </table>
       </td>
       <td>
           <table class="calendartable">
         <tr>
             <td class="calendartable" style="vertical-align: bottom;" rowspan="6"><div class="calendarvertical starmonth">Високосный</div></td>
             <td class="calendartable" colspan="7" style="text-align: center; font-weight: bold;">Звёздный месяц 5.</td>
         </tr>
         <tr>
             <td class="calendartable" colspan="7" style="text-align: center; font-weight: bold;">
                       Порядковый &#x2116;  зв. дня
                   </td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">1</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  2</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">3</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  4</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">5</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  6</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  7</td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">8</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  9</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">10</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  11</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">12</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  13</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">14</td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">15</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  16</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">17</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  18</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">19</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  20</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  21</td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">22</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  23</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">24</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  25</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">26</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  27</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  28</td>
         </tr>
     </table>
       </td>
       <td>
           <table class="calendartable">
         <tr>
             <td class="calendartable bottomspace" style="vertical-align: bottom; background-color: yellow;" rowspan="6">
                       <div class="calendarvertical starmonth">Невисокосный</div></td>
             <td class="calendartable" 
                              colspan="7" 
                              style="text-align: center; font-weight: bold; background-color: yellow;">
                       Звёздный месяц 6.
                   </td>
         </tr>
         <tr>
             <td class="calendartable" colspan="7" style="text-align: center; font-weight: bold; background-color: yellow;">
                       Порядковый &#x2116;  зв. дня
                   </td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">1</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  2</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">3</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  4</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">5</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  6</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  7</td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">8</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  9</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">10</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  11</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">12</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  13</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">14</td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">15</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  16</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">17</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  18</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">19</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  20</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  21</td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">22</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  23</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">24</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  25</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">26</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  27</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">28</td>
         </tr>
     </table>
       </td>
   </tr>
   <tr>
       <td>
           <table class="calendartable">
         <tr>
             <td class="calendartable" style="vertical-align: bottom;" rowspan="6"><div class="calendarvertical starmonth">Високосный</div></td>
             <td class="calendartable" colspan="7" style="text-align: center; font-weight: bold;">Звёздный месяц 7.</td>
         </tr>
         <tr>
             <td class="calendartable" colspan="7" style="text-align: center; font-weight: bold;">
                       Порядковый &#x2116;  зв. дня
                   </td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">1</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  2</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">3</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  4</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">5</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  6</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  7</td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">8</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  9</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">10</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  11</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">12</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  13</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">14</td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">15</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  16</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">17</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  18</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">19</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  20</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  21</td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">22</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  23</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">24</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  25</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">26</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  27</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  28</td>
         </tr>
     </table>
       </td>
       <td>
           <table class="calendartable">
         <tr>
             <td class="calendartable" style="vertical-align: bottom;" rowspan="6"><div class="calendarvertical starmonth">Високосный</div></td>
             <td class="calendartable" colspan="7" style="text-align: center; font-weight: bold;">Звёздный месяц 8.</td>
         </tr>
         <tr>
             <td class="calendartable" colspan="7" style="text-align: center; font-weight: bold;">
                       Порядковый &#x2116;  зв. дня
                   </td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">1</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  2</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">3</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  4</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">5</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  6</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  7</td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">8</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  9</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">10</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  11</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">12</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  13</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">14</td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">15</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  16</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">17</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  18</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">19</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  20</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  21</td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">22</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  23</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">24</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  25</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">26</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  27</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  28</td>
         </tr>
     </table>
       </td>
       <td>
           <table class="calendartable">
         <tr>
             <td class="calendartable" style="vertical-align: bottom;" rowspan="6"><div class="calendarvertical starmonth">Високосный</div></td>
             <td class="calendartable" colspan="7" style="text-align: center; font-weight: bold;">Звёздный месяц 9.</td>
         </tr>
         <tr>
             <td class="calendartable" colspan="7" style="text-align: center; font-weight: bold;">
                       Порядковый &#x2116;  зв. дня
                   </td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">1</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  2</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">3</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  4</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">5</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  6</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  7</td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">8</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  9</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">10</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  11</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">12</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  13</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">14</td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">15</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  16</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">17</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  18</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">19</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  20</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  21</td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">22</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  23</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">24</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  25</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">26</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  27</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  28</td>
         </tr>
     </table>
       </td>
   </tr>
   <tr>
       <td>
           <table class="calendartable">
         <tr>
             <td class="calendartable" style="vertical-align: bottom;" rowspan="6"><div class="calendarvertical starmonth">Високосный</div></td>
             <td class="calendartable" colspan="7" style="text-align: center; font-weight: bold;">Звёздный месяц 10.</td>
         </tr>
         <tr>
             <td class="calendartable" colspan="7" style="text-align: center; font-weight: bold;">
                       Порядковый &#x2116;  зв. дня
                   </td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">1</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  2</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">3</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  4</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">5</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  6</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  7</td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">8</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  9</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">10</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  11</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">12</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  13</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">14</td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">15</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  16</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">17</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  18</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">19</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  20</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  21</td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">22</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  23</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">24</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  25</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">26</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  27</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  28</td>
         </tr>
     </table>
       </td>
       <td>
           <table class="calendartable">
         <tr>
             <td class="calendartable" style="vertical-align: bottom;" rowspan="6"><div class="calendarvertical starmonth">Високосный</div></td>
             <td class="calendartable" colspan="7" style="text-align: center; font-weight: bold;">Звёздный месяц 11.</td>
         </tr>
         <tr>
             <td class="calendartable" colspan="7" style="text-align: center; font-weight: bold;">
                       Порядковый &#x2116;  зв. дня
                   </td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">1</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  2</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">3</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  4</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">5</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  6</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  7</td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">8</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  9</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">10</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  11</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">12</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  13</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">14</td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">15</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  16</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">17</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  18</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">19</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  20</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  21</td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">22</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  23</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">24</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  25</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">26</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  27</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  28</td>
         </tr>
     </table>
       </td>
       <td>
           <table class="calendartable">
         <tr>
             <td class="calendartable" style="vertical-align: bottom;" rowspan="6"><div class="calendarvertical starmonth">Високосный</div></td>
             <td class="calendartable" colspan="7" style="text-align: center; font-weight: bold;">Звёздный месяц 12.</td>
         </tr>
         <tr>
             <td class="calendartable" colspan="7" style="text-align: center; font-weight: bold;">
                       Порядковый &#x2116;  зв. дня
                   </td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">1</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  2</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">3</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  4</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">5</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  6</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  7</td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">8</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  9</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">10</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  11</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">12</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  13</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">14</td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">15</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  16</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">17</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  18</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">19</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  20</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  21</td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">22</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  23</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">24</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  25</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">26</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  27</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  28</td>
         </tr>
     </table>
       </td>
   </tr>
</table>
<br/>
<br/>

<table border="0" style="margin: 10px; border: 10px;">
   <tr>
       <td colspan="3" style="text-align: center; font-weight: bold;">
            СТРУКТУРА НЕВИСОКОСНОГО ЗВЁЗДНОГО ГОДА<br/><br/>
       </td>
   </tr>
   <tr>
       <td>
           <table class="calendartable">
         <tr>
             <td class="calendartable" style="vertical-align: bottom;" rowspan="6"><div class="calendarvertical starmonth">Високосный</div></td>
             <td class="calendartable" colspan="7" style="text-align: center; font-weight: bold;">Звёздный месяц 1.</td>
         </tr>
         <tr>
             <td class="calendartable" colspan="7" style="text-align: center; font-weight: bold;">
                       Порядковый &#x2116;  зв. дня
                   </td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">1</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  2</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">3</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  4</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">5</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  6</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  7</td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">8</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  9</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">10</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  11</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">12</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  13</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">14</td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">15</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  16</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">17</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  18</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">19</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  20</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  21</td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">22</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  23</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">24</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  25</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">26</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  27</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  28</td>
         </tr>
     </table>
       </td>
       <td>
           <table class="calendartable">
         <tr>
             <td class="calendartable" style="vertical-align: bottom;" rowspan="6"><div class="calendarvertical starmonth">Високосный</div></td>
             <td class="calendartable" colspan="7" style="text-align: center; font-weight: bold;">Звёздный месяц 2.</td>
         </tr>
         <tr>
             <td class="calendartable" colspan="7" style="text-align: center; font-weight: bold;">
                       Порядковый &#x2116;  зв. дня
                   </td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">1</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  2</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">3</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  4</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">5</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  6</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  7</td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">8</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  9</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">10</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  11</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">12</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  13</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">14</td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">15</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  16</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">17</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  18</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">19</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  20</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  21</td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">22</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  23</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">24</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  25</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">26</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  27</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  28</td>
         </tr>
     </table>
       </td>
       <td>
           <table class="calendartable">
         <tr>
             <td class="calendartable" style="vertical-align: bottom;" rowspan="6"><div class="calendarvertical starmonth">Високосный</div></td>
             <td class="calendartable" colspan="7" style="text-align: center; font-weight: bold;">Звёздный месяц 3.</td>
         </tr>
         <tr>
             <td class="calendartable" colspan="7" style="text-align: center; font-weight: bold;">
                       Порядковый &#x2116;  зв. дня
                   </td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">1</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  2</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">3</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  4</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">5</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  6</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  7</td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">8</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  9</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">10</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  11</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">12</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  13</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">14</td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">15</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  16</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">17</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  18</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">19</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  20</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  21</td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">22</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  23</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">24</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  25</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">26</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  27</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  28</td>
         </tr>
     </table>
       </td>
   </tr>
   <tr>
       <td>
           <table class="calendartable">
         <tr>
             <td class="calendartable" style="vertical-align: bottom;" rowspan="6"><div class="calendarvertical starmonth">Високосный</div></td>
             <td class="calendartable" colspan="7" style="text-align: center; font-weight: bold;">Звёздный месяц 4.</td>
         </tr>
         <tr>
             <td class="calendartable" colspan="7" style="text-align: center; font-weight: bold;">
                       Порядковый &#x2116;  зв. дня
                   </td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">1</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  2</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">3</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  4</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">5</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  6</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  7</td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">8</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  9</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">10</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  11</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">12</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  13</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">14</td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">15</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  16</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">17</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  18</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">19</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  20</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  21</td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">22</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  23</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">24</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  25</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">26</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  27</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  28</td>
         </tr>
     </table>
       </td>
       <td>
           <table class="calendartable">
         <tr>
             <td class="calendartable" style="vertical-align: bottom;" rowspan="6"><div class="calendarvertical starmonth">Високосный</div></td>
             <td class="calendartable" colspan="7" style="text-align: center; font-weight: bold;">Звёздный месяц 5.</td>
         </tr>
         <tr>
             <td class="calendartable" colspan="7" style="text-align: center; font-weight: bold;">
                       Порядковый &#x2116;  зв. дня
                   </td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">1</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  2</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">3</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  4</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">5</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  6</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  7</td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">8</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  9</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">10</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  11</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">12</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  13</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">14</td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">15</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  16</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">17</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  18</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">19</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  20</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  21</td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">22</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  23</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">24</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  25</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">26</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  27</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  28</td>
         </tr>
     </table>
       </td>
       <td>
           <table class="calendartable">
         <tr>
             <td class="calendartable bottomspace" style="vertical-align: bottom; background-color: yellow;" rowspan="6">
                       <div class="calendarvertical starmonth">Невисокосный</div></td>
             <td class="calendartable" 
                              colspan="7" 
                              style="text-align: center; font-weight: bold; background-color: yellow;">
                       Звёздный месяц 6.
                   </td>
         </tr>
         <tr>
             <td class="calendartable" colspan="7" style="text-align: center; font-weight: bold; background-color: yellow;">
                       Порядковый &#x2116;  зв. дня
                   </td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">1</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  2</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">3</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  4</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">5</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  6</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  7</td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">8</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  9</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">10</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  11</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">12</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  13</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">14</td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">15</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  16</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">17</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  18</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">19</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  20</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  21</td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">22</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  23</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">24</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  25</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">26</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  27</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">28</td>
         </tr>
     </table>
       </td>
   </tr>
   <tr>
       <td>
           <table class="calendartable">
         <tr>
             <td class="calendartable" style="vertical-align: bottom;" rowspan="6"><div class="calendarvertical starmonth">Високосный</div></td>
             <td class="calendartable" colspan="7" style="text-align: center; font-weight: bold;">Звёздный месяц 7.</td>
         </tr>
         <tr>
             <td class="calendartable" colspan="7" style="text-align: center; font-weight: bold;">
                       Порядковый &#x2116;  зв. дня
                   </td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">1</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  2</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">3</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  4</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">5</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  6</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  7</td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">8</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  9</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">10</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  11</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">12</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  13</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">14</td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">15</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  16</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">17</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  18</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">19</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  20</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  21</td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">22</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  23</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">24</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  25</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">26</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  27</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  28</td>
         </tr>
     </table>
       </td>
       <td>
           <table class="calendartable">
         <tr>
             <td class="calendartable" style="vertical-align: bottom;" rowspan="6"><div class="calendarvertical starmonth">Високосный</div></td>
             <td class="calendartable" colspan="7" style="text-align: center; font-weight: bold;">Звёздный месяц 8.</td>
         </tr>
         <tr>
             <td class="calendartable" colspan="7" style="text-align: center; font-weight: bold;">
                       Порядковый &#x2116;  зв. дня
                   </td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">1</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  2</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">3</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  4</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">5</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  6</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  7</td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">8</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  9</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">10</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  11</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">12</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  13</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">14</td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">15</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  16</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">17</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  18</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">19</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  20</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  21</td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">22</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  23</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">24</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  25</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">26</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  27</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  28</td>
         </tr>
     </table>
       </td>
       <td>
           <table class="calendartable">
         <tr>
             <td class="calendartable" style="vertical-align: bottom;" rowspan="6"><div class="calendarvertical starmonth">Високосный</div></td>
             <td class="calendartable" colspan="7" style="text-align: center; font-weight: bold;">Звёздный месяц 9.</td>
         </tr>
         <tr>
             <td class="calendartable" colspan="7" style="text-align: center; font-weight: bold;">
                       Порядковый &#x2116;  зв. дня
                   </td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">1</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  2</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">3</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  4</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">5</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  6</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  7</td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">8</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  9</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">10</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  11</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">12</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  13</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">14</td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">15</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  16</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">17</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  18</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">19</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  20</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  21</td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">22</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  23</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">24</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  25</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">26</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  27</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  28</td>
         </tr>
     </table>
       </td>
   </tr>
   <tr>
       <td>
           <table class="calendartable">
         <tr>
             <td class="calendartable" style="vertical-align: bottom;" rowspan="6"><div class="calendarvertical starmonth">Високосный</div></td>
             <td class="calendartable" colspan="7" style="text-align: center; font-weight: bold;">Звёздный месяц 10.</td>
         </tr>
         <tr>
             <td class="calendartable" colspan="7" style="text-align: center; font-weight: bold;">
                       Порядковый &#x2116;  зв. дня
                   </td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">1</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  2</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">3</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  4</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">5</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  6</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  7</td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">8</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  9</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">10</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  11</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">12</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  13</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">14</td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">15</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  16</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">17</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  18</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">19</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  20</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  21</td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">22</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  23</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">24</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  25</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">26</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  27</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  28</td>
         </tr>
     </table>
       </td>
       <td>
           <table class="calendartable">
         <tr>
             <td class="calendartable" style="vertical-align: bottom;" rowspan="6"><div class="calendarvertical starmonth">Високосный</div></td>
             <td class="calendartable" colspan="7" style="text-align: center; font-weight: bold;">Звёздный месяц 11.</td>
         </tr>
         <tr>
             <td class="calendartable" colspan="7" style="text-align: center; font-weight: bold;">
                       Порядковый &#x2116;  зв. дня
                   </td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">1</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  2</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">3</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  4</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">5</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  6</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  7</td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">8</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  9</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">10</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  11</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">12</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  13</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">14</td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">15</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  16</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">17</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  18</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">19</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  20</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  21</td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">22</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  23</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">24</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  25</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">26</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  27</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  28</td>
         </tr>
     </table>
       </td>
       <td>
           <table class="calendartable">
         <tr>
             <td class="calendartable bottomspace" style="vertical-align: bottom; background-color: yellow;" rowspan="6">
                       <div class="calendarvertical starmonth">Невисокосный</div></td>
             <td class="calendartable" 
                              colspan="7" 
                              style="text-align: center; font-weight: bold; background-color: yellow;">
                       Звёздный месяц 12.
                   </td>
         </tr>
         <tr>
             <td class="calendartable" colspan="7" style="text-align: center; font-weight: bold; background-color: yellow;">
                       Порядковый &#x2116;  зв. дня
                   </td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">1</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  2</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">3</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  4</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">5</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  6</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  7</td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">8</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  9</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">10</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  11</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">12</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  13</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">14</td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">15</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  16</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">17</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  18</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">19</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  20</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  21</td>
         </tr>
         <tr class="calendartable">
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">22</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  23</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">24</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  25</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">26</td>
                   <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: right; font-weight: bold">  27</td>
                   <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: right; font-weight: normal">28</td>
         </tr>
     </table>
       </td>
   </tr>
</table>
<br/><br/>
Каждый звёздный год состоит из 48 звёздных недель. 
Это равняется ровно 336 звёздным дням (каждый звёздный день составляет 60 земных лет).
Таким образом, каждый звёздный год состоит из <nobr>20 160</nobr> земных лет. В течение одного високосного 
звёздного года всегда насчитывается ровно <nobr>7 363 283</nobr> 
(семь миллионов триста шестьдесят три тысячи двести восемьдесят три) земных дня, а в течение одного невисокосного звёздного года — 
ровно <nobr>7 363 282</nobr> земных дня.
<br/>
<br/>
<h4><a name="80640g">Период из четырёх звёздных лет</a></h4>
Звёздные годы, подобно земным годам, группируются по четыре. 
Как правило, только второй звёздный год является невисокосным, 
а остальные — первый, третий и четвёртый — високосными. Однако при необходимости календарной коррекции все четыре года становятся високосными.
Когда это происходит, смотрите в разделе о звёздной эпохе.
Каждая четвёрка звёздных лет состоит ровно из <nobr>80 640</nobr> земных лет.<br/>
Обычная невисокосная четвёрка (когда второй звёздный год является невисокосным, 
а остальные звёздные годы — високосными) состоит из <nobr>29 453 131</nobr> земного дня, а високосная 
(когда все четыре звёздных года являются високосными из-за необходимости коррекции) — из <nobr>29 453 132</nobr> земных дней.

<br/>
<br/>
<table>
<tr>
  <td style="text-align: center;">НЕВИСОКОСНЫЙ ПЕРИОД ИЗ <br/>4 ЗВЁЗДНЫХ ЛЕТ <br/>(80 640 ЗЕМНЫХ ЛЕТ)</td>
  <td style="text-align: center;">ВИСОКОСНЫЙ ПЕРИОД ИЗ <br/>4 ЗЗВЁЗДНЫХ ЛЕТ <br/>(80 640 ЗЕМНЫХ ЛЕТ)</td>
</tr>
<tr>
  <td style="text-align: center;">
     <table border="0" style="margin: 10px; border: 10px;">
          <tr>
             <td class="calendartable" style="border-width: 0px;" colspan="2">
               &nbsp;
             </td>
             <td class="calendartable" style="vertical-align: bottom;">
                 <div class="calendarvertical god">
                    лет 
                 </div>
             </td>
             <td class="calendartable" style="vertical-align: bottom;">
                 <div class="calendarvertical dni">
                    дня 
                 </div>
             </td>
          </tr>
          <tr>
             <td class="calendartable">
                1. 
             </td>
             <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: center; font-weight: bold">
                Високосный звёздный год
             </td>
             <td class="calendartable">
                <nobr>20 160</nobr> 
             </td>
             <td class="calendartable">
                <nobr>7 363 283</nobr>
             </td>
          </tr>
          <tr>
             <td class="calendartable">
                2. 
             </td>
             <td class="calendartable"  style="background-color: rgba(200, 200, 200, 0.5); text-align: center; font-weight: normal">
                Невисокосный звёздный год
             </td>
             <td class="calendartable">
                <nobr>20 160</nobr> 
             </td>
             <td class="calendartable">
                <nobr>7 363 282</nobr>
             </td>
          </tr>
          <tr>
             <td class="calendartable">
                3. 
             </td>
             <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: center; font-weight: bold">
                Високосный звёздный год
             </td>
             <td class="calendartable">
                <nobr>20 160</nobr> 
             </td>
             <td class="calendartable">
                <nobr>7 363 283</nobr>
             </td>
          </tr>
          <tr>
             <td class="calendartable">
                4. 
             </td>
             <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: center; font-weight: bold">
                Високосный звёздный год
             </td>
             <td class="calendartable">
                <nobr>20 160</nobr> 
             </td>
             <td class="calendartable">
                <nobr>7 363 283</nobr>
             </td>
          </tr>
          <tr>
             <td class="calendartable" style="border-width: 0px;" colspan="2">
                итого: 
             </td>
             <td class="calendartable">
                <nobr>80 640</nobr> 
             </td>
             <td class="calendartable">
                <nobr>29 453 131</nobr>
             </td>
          </tr>
     </table>
  </td>
  <td style="text-align: center;">
     <table border="0" style="margin: 10px; border: 10px;">
          <tr>
             <td class="calendartable" style="border-width: 0px;" colspan="2">
               &nbsp;
             </td>
             <td class="calendartable" style="vertical-align: bottom;">
                 <div class="calendarvertical god">
                    лет 
                 </div>
             </td>
             <td class="calendartable" style="vertical-align: bottom;">
                 <div class="calendarvertical dni">
                    дня 
                 </div>
             </td>
          </tr>
          <tr>
             <td class="calendartable">
                1. 
             </td>
             <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: center; font-weight: bold">
                Високосный звёздный год
             </td>
             <td class="calendartable">
                <nobr>20 160</nobr> 
             </td>
             <td class="calendartable">
                <nobr>7 363 283</nobr>
             </td>
          </tr>
          <tr>
             <td class="calendartable">
                2. 
             </td>
             <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: center; font-weight: bold">
                Високосный звёздный год
             </td>
             <td class="calendartable">
                <nobr>20 160</nobr> 
             </td>
             <td class="calendartable">
                <nobr>7 363 283</nobr>
             </td>
          </tr>
          <tr>
             <td class="calendartable">
                3. 
             </td>
             <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: center; font-weight: bold">
                Високосный звёздный год
             </td>
             <td class="calendartable">
                <nobr>20 160</nobr> 
             </td>
             <td class="calendartable">
                <nobr>7 363 283</nobr>
             </td>
          </tr>
          <tr>
             <td class="calendartable">
                4. 
             </td>
             <td class="calendartable"  style="background-color: rgba(150, 150, 150, 0.9); text-align: center; font-weight: bold">
                Високосный звёздный год
             </td>
             <td class="calendartable">
                <nobr>20 160</nobr> 
             </td>
             <td class="calendartable">
                <nobr>7 363 283</nobr>
             </td>
          </tr>
          <tr>
             <td class="calendartable" style="border-width: 0px;" colspan="2">
                итого: 
             </td>
             <td class="calendartable">
                <nobr>80 640</nobr> 
             </td>
             <td class="calendartable">
                <nobr>29 453 132</nobr>
             </td>
          </tr>
     </table>
  </td>
</tr>
</table>
<br/>
<br/>
<h4><a name="10080000g">Звёздная эпоха</a></h4>
Звёздная эпоха — последний и самый большой период в болгарском календаре. 
В нём календарная коррекция окончательно завершена, 
поэтому этот период не имеет високосного и невисокосного вариантов. Он состоит из 125 периодов по 4 звёздных года, 
то есть ровно из 500 звёздных лет.
<br/>
Все периоды по 4 звёздных года являются невисокосными (это означает, что второй звёздный год является невисокосным, 
а первый, третий и четвёртый звёздные годы — високосными),<br/>
за исключением<br/>
63<sup>-го</sup> периода из 4 звёздных лет.
Он является високосным, что означает, что в нём все 4 звёздных года являются високосными.<br/><br/>
То есть звёздный год под номером 250 является високосным.
Звёздная эпоха состоит из <nobr>10 080 000</nobr> (десяти миллионов восьмидесяти тысяч) земных лет, 
или ровно <nobr>3 681 641 376</nobr> 
(трёх миллиардов шестисот восьмидесяти одного миллиона шестисот сорока одной тысячи трёхсот семидесяти шести) земных дней.
<br/><br/>
<table class="calendartable" style="margin-right: 10px; padding-right: 10px;">
   <tr>
      <td class="e4syn_1" colspan="4">1</td>    
      <td class="e4syn_2" colspan="4">2</td>    
      <td class="e4syn_1" colspan="4">3</td>    
      <td class="e4syn_2" colspan="4">4</td>    
      <td class="e4syn_1" colspan="4">5</td>    
      <td class="e4syn_2" colspan="4">6</td>    
      <td class="e4syn_1" colspan="4">7</td>    
      <td class="e4syn_2" colspan="4">8</td>    
      <td class="e4syn_1" colspan="4">9</td>    
      <td class="e4syn_2" colspan="4">10</td>    
   </tr>
   <tr>
      <td class="esyl_1">1</td><td class="esyn_1">2</td><td class="esyl_1">3</td><td class="esyl_1">4</td>    
      <td class="esyl_2">5</td><td class="esyn_2">6</td><td class="esyl_2">7</td><td class="esyl_2">8</td>    
      <td class="esyl_1">9</td><td class="esyn_1">10</td><td class="esyl_1">11</td><td class="esyl_1">12</td>    
      <td class="esyl_2">13</td><td class="esyn_2">14</td><td class="esyl_2">15</td><td class="esyl_2">16</td>    
      <td class="esyl_1">17</td><td class="esyn_1">18</td><td class="esyl_1">19</td><td class="esyl_1">20</td>    
      <td class="esyl_2">21</td><td class="esyn_2">22</td><td class="esyl_2">23</td><td class="esyl_2">24</td>    
      <td class="esyl_1">25</td><td class="esyn_1">26</td><td class="esyl_1">27</td><td class="esyl_1">28</td>    
      <td class="esyl_2">29</td><td class="esyn_2">30</td><td class="esyl_2">31</td><td class="esyl_2">32</td>    
      <td class="esyl_1">33</td><td class="esyn_1">34</td><td class="esyl_1">35</td><td class="esyl_1">36</td>    
      <td class="esyl_2">37</td><td class="esyn_2">38</td><td class="esyl_2">39</td><td class="esyl_2">40</td>    
   </tr>
   <tr>
      <td class="e4syn_2" colspan="4">11</td>    
      <td class="e4syn_1" colspan="4">12</td>    
      <td class="e4syn_2" colspan="4">13</td>    
      <td class="e4syn_1" colspan="4">14</td>    
      <td class="e4syn_2" colspan="4">15</td>    
      <td class="e4syn_1" colspan="4">16</td>    
      <td class="e4syn_2" colspan="4">17</td>    
      <td class="e4syn_1" colspan="4">18</td>    
      <td class="e4syn_2" colspan="4">19</td>    
      <td class="e4syn_1" colspan="4">20</td>    
   </tr>
   <tr>
      <td class="esyl_2">41</td><td class="esyn_2">42</td><td class="esyl_2">43</td><td class="esyl_2">44</td>    
      <td class="esyl_1">45</td><td class="esyn_1">46</td><td class="esyl_1">47</td><td class="esyl_1">48</td>    
      <td class="esyl_2">49</td><td class="esyn_2">50</td><td class="esyl_2">51</td><td class="esyl_2">52</td>    
      <td class="esyl_1">53</td><td class="esyn_1">54</td><td class="esyl_1">55</td><td class="esyl_1">56</td>    
      <td class="esyl_2">57</td><td class="esyn_2">58</td><td class="esyl_2">59</td><td class="esyl_2">60</td>    
      <td class="esyl_1">61</td><td class="esyn_1">62</td><td class="esyl_1">63</td><td class="esyl_1">64</td>    
      <td class="esyl_2">65</td><td class="esyn_2">66</td><td class="esyl_2">67</td><td class="esyl_2">68</td>    
      <td class="esyl_1">69</td><td class="esyn_1">70</td><td class="esyl_1">71</td><td class="esyl_1">72</td>    
      <td class="esyl_2">73</td><td class="esyn_2">74</td><td class="esyl_2">75</td><td class="esyl_2">76</td>    
      <td class="esyl_1">77</td><td class="esyn_1">78</td><td class="esyl_1">79</td><td class="esyl_1">80</td>    
   </tr>
   <tr>
      <td class="e4syn_1" colspan="4">21</td>    
      <td class="e4syn_2" colspan="4">22</td>    
      <td class="e4syn_1" colspan="4">23</td>    
      <td class="e4syn_2" colspan="4">24</td>    
      <td class="e4syn_1" colspan="4">25</td>    
      <td class="e4syn_2" colspan="4">26</td>    
      <td class="e4syn_1" colspan="4">27</td>    
      <td class="e4syn_2" colspan="4">28</td>    
      <td class="e4syn_1" colspan="4">29</td>    
      <td class="e4syn_2" colspan="4">30</td>    
   </tr>
   <tr>
      <td class="esyl_1">81</td><td class="esyn_1">82</td><td class="esyl_1">83</td><td class="esyl_1">84</td>    
      <td class="esyl_2">85</td><td class="esyn_2">86</td><td class="esyl_2">87</td><td class="esyl_2">88</td>    
      <td class="esyl_1">89</td><td class="esyn_1">90</td><td class="esyl_1">91</td><td class="esyl_1">92</td>    
      <td class="esyl_2">93</td><td class="esyn_2">94</td><td class="esyl_2">95</td><td class="esyl_2">96</td>    
      <td class="esyl_1">97</td><td class="esyn_1">98</td><td class="esyl_1">99</td><td class="esyl_1">100</td>    
      <td class="esyl_2">101</td><td class="esyn_2">102</td><td class="esyl_2">103</td><td class="esyl_2">104</td>    
      <td class="esyl_1">105</td><td class="esyn_1">106</td><td class="esyl_1">107</td><td class="esyl_1">108</td>    
      <td class="esyl_2">109</td><td class="esyn_2">110</td><td class="esyl_2">111</td><td class="esyl_2">112</td>    
      <td class="esyl_1">113</td><td class="esyn_1">114</td><td class="esyl_1">115</td><td class="esyl_1">116</td>    
      <td class="esyl_2">117</td><td class="esyn_2">118</td><td class="esyl_2">119</td><td class="esyl_2">120</td>    
   </tr>
   <tr>
      <td class="e4syn_2" colspan="4">31</td>    
      <td class="e4syn_1" colspan="4">32</td>    
      <td class="e4syn_2" colspan="4">33</td>    
      <td class="e4syn_1" colspan="4">34</td>    
      <td class="e4syn_2" colspan="4">35</td>    
      <td class="e4syn_1" colspan="4">36</td>    
      <td class="e4syn_2" colspan="4">37</td>    
      <td class="e4syn_1" colspan="4">38</td>    
      <td class="e4syn_2" colspan="4">39</td>    
      <td class="e4syn_1" colspan="4">40</td>    
   </tr>
   <tr>
      <td class="esyl_2">121</td><td class="esyn_2">122</td><td class="esyl_2">123</td><td class="esyl_2">124</td>    
      <td class="esyl_1">125</td><td class="esyn_1">126</td><td class="esyl_1">127</td><td class="esyl_1">128</td>    
      <td class="esyl_2">129</td><td class="esyn_2">130</td><td class="esyl_2">131</td><td class="esyl_2">132</td>    
      <td class="esyl_1">133</td><td class="esyn_1">134</td><td class="esyl_1">135</td><td class="esyl_1">136</td>    
      <td class="esyl_2">137</td><td class="esyn_2">138</td><td class="esyl_2">139</td><td class="esyl_2">140</td>    
      <td class="esyl_1">141</td><td class="esyn_1">142</td><td class="esyl_1">143</td><td class="esyl_1">144</td>    
      <td class="esyl_2">145</td><td class="esyn_2">146</td><td class="esyl_2">147</td><td class="esyl_2">148</td>    
      <td class="esyl_1">149</td><td class="esyn_1">150</td><td class="esyl_1">151</td><td class="esyl_1">152</td>    
      <td class="esyl_2">153</td><td class="esyn_2">154</td><td class="esyl_2">155</td><td class="esyl_2">156</td>    
      <td class="esyl_1">157</td><td class="esyn_1">158</td><td class="esyl_1">159</td><td class="esyl_1">160</td>    
   </tr>
   <tr>
      <td class="e4syn_1" colspan="4">41</td>    
      <td class="e4syn_2" colspan="4">42</td>    
      <td class="e4syn_1" colspan="4">43</td>    
      <td class="e4syn_2" colspan="4">44</td>    
      <td class="e4syn_1" colspan="4">45</td>    
      <td class="e4syn_2" colspan="4">46</td>    
      <td class="e4syn_1" colspan="4">47</td>    
      <td class="e4syn_2" colspan="4">48</td>    
      <td class="e4syn_1" colspan="4">49</td>    
      <td class="e4syn_2" colspan="4">50</td>    
   </tr>
   <tr>
      <td class="esyl_1">161</td><td class="esyn_1">162</td><td class="esyl_1">163</td><td class="esyl_1">164</td>    
      <td class="esyl_2">165</td><td class="esyn_2">166</td><td class="esyl_2">167</td><td class="esyl_2">168</td>    
      <td class="esyl_1">169</td><td class="esyn_1">170</td><td class="esyl_1">171</td><td class="esyl_1">172</td>    
      <td class="esyl_2">173</td><td class="esyn_2">174</td><td class="esyl_2">175</td><td class="esyl_2">176</td>    
      <td class="esyl_1">177</td><td class="esyn_1">178</td><td class="esyl_1">179</td><td class="esyl_1">180</td>    
      <td class="esyl_2">181</td><td class="esyn_2">182</td><td class="esyl_2">183</td><td class="esyl_2">184</td>    
      <td class="esyl_1">185</td><td class="esyn_1">186</td><td class="esyl_1">187</td><td class="esyl_1">188</td>    
      <td class="esyl_2">189</td><td class="esyn_2">290</td><td class="esyl_2">291</td><td class="esyl_2">292</td>    
      <td class="esyl_1">293</td><td class="esyn_1">294</td><td class="esyl_1">295</td><td class="esyl_1">296</td>    
      <td class="esyl_2">297</td><td class="esyn_2">298</td><td class="esyl_2">299</td><td class="esyl_2">200</td>    
   </tr>
   <tr>
      <td class="e4syn_2" colspan="4">51</td>    
      <td class="e4syn_1" colspan="4">52</td>    
      <td class="e4syn_2" colspan="4">53</td>    
      <td class="e4syn_1" colspan="4">54</td>    
      <td class="e4syn_2" colspan="4">55</td>    
      <td class="e4syn_1" colspan="4">56</td>    
      <td class="e4syn_2" colspan="4">57</td>    
      <td class="e4syn_1" colspan="4">58</td>    
      <td class="e4syn_2" colspan="4">59</td>    
      <td class="e4syn_1" colspan="4">60</td>    
   </tr>
   <tr>
      <td class="esyl_2">201</td><td class="esyn_2">202</td><td class="esyl_2">203</td><td class="esyl_2">204</td>    
      <td class="esyl_1">205</td><td class="esyn_1">206</td><td class="esyl_1">207</td><td class="esyl_1">208</td>    
      <td class="esyl_2">209</td><td class="esyn_2">210</td><td class="esyl_2">211</td><td class="esyl_2">212</td>    
      <td class="esyl_1">213</td><td class="esyn_1">214</td><td class="esyl_1">215</td><td class="esyl_1">216</td>    
      <td class="esyl_2">217</td><td class="esyn_2">218</td><td class="esyl_2">219</td><td class="esyl_2">220</td>    
      <td class="esyl_1">221</td><td class="esyn_1">222</td><td class="esyl_1">223</td><td class="esyl_1">224</td>    
      <td class="esyl_2">225</td><td class="esyn_2">226</td><td class="esyl_2">227</td><td class="esyl_2">228</td>    
      <td class="esyl_1">229</td><td class="esyn_1">230</td><td class="esyl_1">231</td><td class="esyl_1">232</td>    
      <td class="esyl_2">233</td><td class="esyn_2">234</td><td class="esyl_2">235</td><td class="esyl_2">236</td>    
      <td class="esyl_1">237</td><td class="esyn_1">238</td><td class="esyl_1">239</td><td class="esyl_1">240</td>    
   </tr>
   <tr>
      <td class="e4syn_1" colspan="4">61</td>    
      <td class="e4syn_2" colspan="4">62</td>    
      <td colspan="42"></td>    
   </tr>
   <tr>
      <td class="esyl_1">241</td><td class="esyn_1">242</td><td class="esyl_1">243</td><td class="esyl_1">244</td>    
      <td class="esyl_2">245</td><td class="esyn_2">246</td><td class="esyl_2">247</td><td class="esyl_2">248</td>    
      <td colspan="42"></td>
   </tr>
   <tr>
      <td class="e4syl_2" colspan="4">63</td>    
      <td colspan="46" rowspan="2" style="text-align: left; padding-left: 12px;">
63<sup>-е</sup> звёздное четырёхлетие — единственное в звёздной эре, в котором все четыре звёздных года являются високосными.  
       </td>    
   </tr>
   <tr>
      <td class="esyl_2">249</td><td class="esyl_2">250</td><td class="esyl_2">251</td><td class="esyl_2">252</td>    
      <!-- <td colspan="46"></td>  -->
   </tr>
   <tr>
      <td class="e4syn_1" colspan="4">64</td>    
      <td class="e4syn_2" colspan="4">65</td>    
      <td colspan="42"></td>    
   </tr>
   <tr>
      <td class="esyl_1">253</td><td class="esyn_1">254</td><td class="esyl_1">255</td><td class="esyl_1">256</td>    
      <td class="esyl_2">257</td><td class="esyn_2">258</td><td class="esyl_2">259</td><td class="esyl_2">260</td>    
      <td colspan="42"></td> 
   </tr>
   <tr>
      <td class="e4syn_2" colspan="4">66</td>    
      <td class="e4syn_1" colspan="4">67</td>    
      <td class="e4syn_2" colspan="4">68</td>    
      <td class="e4syn_1" colspan="4">69</td>    
      <td class="e4syn_2" colspan="4">70</td>    
      <td class="e4syn_1" colspan="4">71</td>    
      <td class="e4syn_2" colspan="4">72</td>    
      <td class="e4syn_1" colspan="4">73</td>    
      <td class="e4syn_2" colspan="4">74</td>    
      <td class="e4syn_1" colspan="4">75</td>    
   </tr>
   <tr>
      <td class="esyl_2">261</td><td class="esyn_2">262</td><td class="esyl_2">263</td><td class="esyl_2">264</td>    
      <td class="esyl_1">265</td><td class="esyn_1">266</td><td class="esyl_1">267</td><td class="esyl_1">268</td>    
      <td class="esyl_2">269</td><td class="esyn_2">270</td><td class="esyl_2">271</td><td class="esyl_2">272</td>    
      <td class="esyl_1">273</td><td class="esyn_1">274</td><td class="esyl_1">275</td><td class="esyl_1">276</td>    
      <td class="esyl_2">277</td><td class="esyn_2">278</td><td class="esyl_2">279</td><td class="esyl_2">280</td>    
      <td class="esyl_1">281</td><td class="esyn_1">282</td><td class="esyl_1">283</td><td class="esyl_1">284</td>    
      <td class="esyl_2">285</td><td class="esyn_2">286</td><td class="esyl_2">287</td><td class="esyl_2">288</td>    
      <td class="esyl_1">289</td><td class="esyn_1">290</td><td class="esyl_1">291</td><td class="esyl_1">292</td>    
      <td class="esyl_2">293</td><td class="esyn_2">294</td><td class="esyl_2">295</td><td class="esyl_2">296</td>    
      <td class="esyl_1">297</td><td class="esyn_1">298</td><td class="esyl_1">299</td><td class="esyl_1">300</td>    
   </tr>
   <tr>
      <td class="e4syn_1" colspan="4">76</td>    
      <td class="e4syn_2" colspan="4">77</td>    
      <td class="e4syn_1" colspan="4">78</td>    
      <td class="e4syn_2" colspan="4">79</td>    
      <td class="e4syn_1" colspan="4">80</td>    
      <td class="e4syn_2" colspan="4">81</td>    
      <td class="e4syn_1" colspan="4">82</td>    
      <td class="e4syn_2" colspan="4">83</td>    
      <td class="e4syn_1" colspan="4">84</td>    
      <td class="e4syn_2" colspan="4">85</td>    
   </tr>
   <tr>
      <td class="esyl_1">301</td><td class="esyn_1">302</td><td class="esyl_1">303</td><td class="esyl_1">304</td>    
      <td class="esyl_2">305</td><td class="esyn_2">306</td><td class="esyl_2">307</td><td class="esyl_2">308</td>    
      <td class="esyl_1">309</td><td class="esyn_1">310</td><td class="esyl_1">311</td><td class="esyl_1">312</td>    
      <td class="esyl_2">313</td><td class="esyn_2">314</td><td class="esyl_2">315</td><td class="esyl_2">316</td>    
      <td class="esyl_1">317</td><td class="esyn_1">318</td><td class="esyl_1">319</td><td class="esyl_1">320</td>    
      <td class="esyl_2">321</td><td class="esyn_2">322</td><td class="esyl_2">323</td><td class="esyl_2">324</td>    
      <td class="esyl_1">325</td><td class="esyn_1">326</td><td class="esyl_1">327</td><td class="esyl_1">328</td>    
      <td class="esyl_2">329</td><td class="esyn_2">330</td><td class="esyl_2">331</td><td class="esyl_2">332</td>    
      <td class="esyl_1">333</td><td class="esyn_1">334</td><td class="esyl_1">335</td><td class="esyl_1">336</td>    
      <td class="esyl_2">337</td><td class="esyn_2">338</td><td class="esyl_2">339</td><td class="esyl_2">340</td>    
   </tr>
   <tr>
      <td class="e4syn_2" colspan="4">86</td>    
      <td class="e4syn_1" colspan="4">87</td>    
      <td class="e4syn_2" colspan="4">88</td>    
      <td class="e4syn_1" colspan="4">89</td>    
      <td class="e4syn_2" colspan="4">90</td>    
      <td class="e4syn_1" colspan="4">91</td>    
      <td class="e4syn_2" colspan="4">92</td>    
      <td class="e4syn_1" colspan="4">93</td>    
      <td class="e4syn_2" colspan="4">94</td>    
      <td class="e4syn_1" colspan="4">95</td>    
   </tr>
   <tr>
      <td class="esyl_2">341</td><td class="esyn_2">342</td><td class="esyl_2">343</td><td class="esyl_2">344</td>    
      <td class="esyl_1">345</td><td class="esyn_1">346</td><td class="esyl_1">347</td><td class="esyl_1">348</td>    
      <td class="esyl_2">349</td><td class="esyn_2">350</td><td class="esyl_2">351</td><td class="esyl_2">352</td>    
      <td class="esyl_1">353</td><td class="esyn_1">354</td><td class="esyl_1">355</td><td class="esyl_1">356</td>    
      <td class="esyl_2">357</td><td class="esyn_2">358</td><td class="esyl_2">359</td><td class="esyl_2">360</td>    
      <td class="esyl_1">361</td><td class="esyn_1">362</td><td class="esyl_1">363</td><td class="esyl_1">364</td>    
      <td class="esyl_2">365</td><td class="esyn_2">366</td><td class="esyl_2">367</td><td class="esyl_2">368</td>    
      <td class="esyl_1">369</td><td class="esyn_1">370</td><td class="esyl_1">371</td><td class="esyl_1">372</td>    
      <td class="esyl_2">373</td><td class="esyn_2">374</td><td class="esyl_2">375</td><td class="esyl_2">376</td>    
      <td class="esyl_1">377</td><td class="esyn_1">378</td><td class="esyl_1">379</td><td class="esyl_1">380</td>    
   </tr>
   <tr>
      <td class="e4syn_1" colspan="4">96</td>    
      <td class="e4syn_2" colspan="4">97</td>    
      <td class="e4syn_1" colspan="4">98</td>    
      <td class="e4syn_2" colspan="4">99</td>    
      <td class="e4syn_1" colspan="4">100</td>    
      <td class="e4syn_2" colspan="4">101</td>    
      <td class="e4syn_1" colspan="4">102</td>    
      <td class="e4syn_2" colspan="4">103</td>    
      <td class="e4syn_1" colspan="4">104</td>    
      <td class="e4syn_2" colspan="4">105</td>    
   </tr>
   <tr>
      <td class="esyl_1">381</td><td class="esyn_1">382</td><td class="esyl_1">383</td><td class="esyl_1">384</td>    
      <td class="esyl_2">385</td><td class="esyn_2">386</td><td class="esyl_2">387</td><td class="esyl_2">388</td>    
      <td class="esyl_1">389</td><td class="esyn_1">390</td><td class="esyl_1">391</td><td class="esyl_1">392</td>    
      <td class="esyl_2">393</td><td class="esyn_2">394</td><td class="esyl_2">395</td><td class="esyl_2">396</td>    
      <td class="esyl_1">397</td><td class="esyn_1">398</td><td class="esyl_1">399</td><td class="esyl_1">400</td>    
      <td class="esyl_2">401</td><td class="esyn_2">402</td><td class="esyl_2">403</td><td class="esyl_2">404</td>    
      <td class="esyl_1">405</td><td class="esyn_1">406</td><td class="esyl_1">407</td><td class="esyl_1">408</td>    
      <td class="esyl_2">409</td><td class="esyn_2">410</td><td class="esyl_2">411</td><td class="esyl_2">412</td>    
      <td class="esyl_1">413</td><td class="esyn_1">414</td><td class="esyl_1">415</td><td class="esyl_1">416</td>    
      <td class="esyl_2">417</td><td class="esyn_2">418</td><td class="esyl_2">419</td><td class="esyl_2">420</td>    
   </tr>
   <tr>
      <td class="e4syn_2" colspan="4">106</td>    
      <td class="e4syn_1" colspan="4">107</td>    
      <td class="e4syn_2" colspan="4">108</td>    
      <td class="e4syn_1" colspan="4">109</td>    
      <td class="e4syn_2" colspan="4">110</td>    
      <td class="e4syn_1" colspan="4">111</td>    
      <td class="e4syn_2" colspan="4">112</td>    
      <td class="e4syn_1" colspan="4">113</td>    
      <td class="e4syn_2" colspan="4">114</td>    
      <td class="e4syn_1" colspan="4">115</td>    
   </tr>
   <tr>
      <td class="esyl_2">421</td><td class="esyn_2">422</td><td class="esyl_2">423</td><td class="esyl_2">424</td>    
      <td class="esyl_1">425</td><td class="esyn_1">426</td><td class="esyl_1">427</td><td class="esyl_1">428</td>    
      <td class="esyl_2">429</td><td class="esyn_2">430</td><td class="esyl_2">431</td><td class="esyl_2">432</td>    
      <td class="esyl_1">433</td><td class="esyn_1">434</td><td class="esyl_1">435</td><td class="esyl_1">436</td>    
      <td class="esyl_2">437</td><td class="esyn_2">438</td><td class="esyl_2">439</td><td class="esyl_2">440</td>    
      <td class="esyl_1">441</td><td class="esyn_1">442</td><td class="esyl_1">443</td><td class="esyl_1">444</td>    
      <td class="esyl_2">445</td><td class="esyn_2">446</td><td class="esyl_2">447</td><td class="esyl_2">448</td>    
      <td class="esyl_1">449</td><td class="esyn_1">450</td><td class="esyl_1">451</td><td class="esyl_1">452</td>    
      <td class="esyl_2">453</td><td class="esyn_2">454</td><td class="esyl_2">455</td><td class="esyl_2">456</td>    
      <td class="esyl_1">457</td><td class="esyn_1">458</td><td class="esyl_1">459</td><td class="esyl_1">460</td>    
   </tr>
   <tr>
      <td class="e4syn_1" colspan="4">116</td>    
      <td class="e4syn_2" colspan="4">117</td>    
      <td class="e4syn_1" colspan="4">118</td>    
      <td class="e4syn_2" colspan="4">119</td>    
      <td class="e4syn_1" colspan="4">120</td>    
      <td class="e4syn_2" colspan="4">121</td>    
      <td class="e4syn_1" colspan="4">122</td>    
      <td class="e4syn_2" colspan="4">123</td>    
      <td class="e4syn_1" colspan="4">124</td>    
      <td class="e4syn_2" colspan="4">125</td>    
   </tr>
   <tr>
      <td class="esyl_1">461</td><td class="esyn_1">462</td><td class="esyl_1">463</td><td class="esyl_1">464</td>    
      <td class="esyl_2">465</td><td class="esyn_2">466</td><td class="esyl_2">467</td><td class="esyl_2">468</td>    
      <td class="esyl_1">469</td><td class="esyn_1">470</td><td class="esyl_1">471</td><td class="esyl_1">472</td>    
      <td class="esyl_2">473</td><td class="esyn_2">474</td><td class="esyl_2">475</td><td class="esyl_2">476</td>    
      <td class="esyl_1">477</td><td class="esyn_1">478</td><td class="esyl_1">479</td><td class="esyl_1">480</td>    
      <td class="esyl_2">481</td><td class="esyn_2">482</td><td class="esyl_2">483</td><td class="esyl_2">484</td>    
      <td class="esyl_1">485</td><td class="esyn_1">486</td><td class="esyl_1">487</td><td class="esyl_1">488</td>    
      <td class="esyl_2">489</td><td class="esyn_2">490</td><td class="esyl_2">491</td><td class="esyl_2">492</td>    
      <td class="esyl_1">493</td><td class="esyn_1">494</td><td class="esyl_1">495</td><td class="esyl_1">496</td>    
      <td class="esyl_2">497</td><td class="esyn_2">498</td><td class="esyl_2">499</td><td class="esyl_2">500</td>    
   </tr>
</table>
<br/>
<br/>

<?php include('footer.php');?>
</body>
</html>

