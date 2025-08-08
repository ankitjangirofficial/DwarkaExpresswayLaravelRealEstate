function unicodekruti(herotext)
{

var array_one = new Array(

"'" ,	"\*" ,
"\"" ,	"Þ" ,
"‘" ,	"\^" ,
"’" ,	"\*" ,
"“" ,	"Þ" ,
"”" ,	"ß" ,
"\(" ,	"¼" ,
"\)" ,	"½" ,
"\{" ,	"¿" ,
"\}" ,	"À" ,
"\[" ,	"¼" , // there is no symbol for [ in Krutidev.
"\]" ,	"½" , // there is no symbol for ] in Krutidev.

"_" ,	"\&" ,
"-" ,	"\&" ,
"x" ,	"Û" ,
"\+" ,	"$" ,
"\=" ,	"¾" ,

"।" ,		"A" ,
"॰" ,		"ñ" , // laaghava
"." ,	"-" , // Full stop
"?" ,	"\\" ,
"\," ,	"\]" ,
"%" ,	"þ" , // Kaamachalaaoo.
"\:" ,	"%" , 
"\;" ,	"\(" ,
"\/" ,	"@" ,
// There is no symbol in Krutidev for hash (#).
"#" , "ü" , // Kaamachalaaoo.

// ú û ü ý þ ÿ  remain unchanged in Krutidev.


"०" ,		"å" ,
"१" ,		"ƒ" ,
"२" ,		"„" ,
"३" ,		"…" ,
"४" ,		"†" ,
"५" ,		"‡" ,
"६" ,		"ˆ" ,
"७" ,		"‰" ,
"८" ,		"Š" ,
"९" ,		"\‹" ,

"क़्" ,	"D\+" ,
"ख़्" ,	"\[\+" ,
"ग़्" ,	"X+" ,
"ज़्" ,	"T\+" ,
"ऩ्" ,	"U\+" ,
"फ़्" ,	"¶\+" ,
"य़्" ,	"¸\+" ,

"क़" ,	"d\+" ,
"ख़" ,	"[k\+" ,
"ग़" ,	"x\+" ,
"ज़" ,	"t\+" ,
"ड़" ,		"M\+" ,
"ढ़" ,		"<\+" ,
"ऩ" ,	"u\+" ,
"फ़" ,	"Q\+" ,
"य़" ,	";\+" ,
"ऱ" ,		"j\+" ,

"कृ" ,	"—" ,
"क्क" ,	"ô" ,
"क्त" ,	"ä" ,
"क्ष्" ,	"\{" ,
"क्ष" ,	"\{k" ,
"ज्ञ्" ,	"K~" ,
"ज्ञ" ,	"K" ,

"ट्ट" ,	"ê" ,
"ट्ठ" ,	"ë" ,
"ड्ड" ,	"ì" ,
"ड्ढ" ,	"ï" ,

"त्त्" ,	"Ù" ,
"त्त" ,	"Ùk" ,
"त्र्" ,	"«" ,
"त्र" ,	"\=" ,

"दृ" ,	"–" ,
"द्द" ,	"í" ,
"द्ध" ,	"\)" ,
"द्य" ,	"\|" ,
"द्व" ,	"\}" ,

"छ्य" ,	"Nî" ,
"ट्य" ,	"Vî" ,
"ठ्य" ,	"Bî" ,
"ड्य" ,	"Mî" ,
"ढ्य" ,	"\<î" ,

"छ्र" ,	"Nª" ,
"ट्र" ,	"Vª" ,
"ठ्र" ,	"Bª" ,
"ड्र" ,	"Mª" ,
"ढ्र" ,	"<ª" ,

"क्र" ,	"Ø" ,
"द्र" ,	"æ" ,
"प्र" ,	"ç" ,
"फ्र" ,	"Ý" ,
"श्र्" ,	"Üz" ,
"श्र" ,	"J" ,

"शृ" ,	"Ük`" , // spacial form
"श्व" ,	"Üo" , // spacial form

"हृ" ,	"â" ,
"ह्न" ,	"à" ,
"ह्म" ,	"ã" ,
"ह्य" ,	"á" ,
"ह्र" ,	"ºz" ,
"ह्" ,	"º" ,

"्र" ,	"z" ,

"रु" ,	"\#" ,
"रू" ,	"\:" ,

"ओ" ,	"vks" ,
"औ" ,	"vkS" ,
"ऑ" ,	"v‚" ,
"आ" ,	"vk" ,
"अ" ,	"v" ,
"ईं" ,	"b±" ,
"ई" ,	"Ã" ,
//"ई" ,		"bZ" ,
"इ" ,	"b" ,
"उ" ,	"m" ,
"ऊ" ,	"Å" ,
"ऐ" ,	"\,s" ,
"ए" ,	"\," ,
"ऋ" ,	"_" ,

"क्" ,	"D" ,
"क" ,	"d" ,
"ख्" ,	"\[" ,
"ख" ,	"\[k" ,
"ग्" ,	"X" ,
"ग" ,	"x" ,
"घ्" ,	"\?" ,
"घ" ,	"\?k" ,
"ङ" ,		"³" ,

"च्" ,	"P" ,
"च" ,	"p" ,
"छ" ,	"N" ,
"ज्" ,	"T" ,
"ज" ,	"t" ,
"झ्" ,	"÷" ,
"झ" ,	"\>" ,
"ञ" ,	"¥" ,
"ट" ,	"V" ,
"ठ" ,	"B" ,
"ड" ,	"M" ,
"ढ" ,	"\<" ,
"ण्" ,	"." ,
"ण" ,	".k" ,
"त्" ,	"R" ,
"त" ,	"r" ,
"थ्" ,	"F" ,
"थ" ,	"Fk" ,
"द" ,	"n" ,
"ध्" ,	"è" ,
"ध" ,	"èk" ,
"न्" ,	"U" ,
"न" ,	"u" ,
"प्" ,	"I" ,
"प" ,	"i" ,
"फ्" ,	"¶" ,
"फ" ,	"Q" ,
"ब्" ,	"C" ,
"ब" ,	"c" ,
"भ्" ,	"H" ,
"भ" ,	"Hk" ,
"म्" ,	"E" ,
"म" ,	"e" ,
"य्" ,	"¸" ,
"य" ,	"\;" ,
"र" ,	"j" ,
"ल्" ,	"Y" ,
"ल" ,	"y" ,
"ळ" ,	"G" ,
"व्" ,	"O" ,
"व" ,	"o" ,
"श्" ,	"\'" ,
"श" ,	"\'k" ,
"ष्" ,	"\"" ,
"ष" ,	"\"k" ,
"स्" ,	"L" ,
"स" ,	"l" ,
"ह" ,	"g" ,

"ॉ" ,	"\‚" ,
"ॅ" ,	"W" ,
"ो" ,	"ks" ,
"ौ" ,	"kS" ,
"ा" ,	"k" ,
"ीं" ,	"È" ,
"ी" ,	"h" ,
"ु" ,	"q" ,
"ू" ,	"w" ,
"ृ" ,	"`" ,
"े" ,	"s" ,
"ै" ,	"S" ,
"ं" ,	"a" ,
"ँ" ,	"¡" ,
"ः" ,	"%" ,
"ऽ" ,	"·" ,
"्" ,	"~" ,
"़" ,	"\+" 	 );
  
var array_one_length = array_one.length ;

var modified_substring = herotext + " " ;	// an space added to help recognise halant at the end of file


//*************************************************************
//  Break the long text into small bunches of max. max_text_size  characters each.
//*************************************************************
    var text_size = modified_substring.length ;	
	
    var processed_text = '' ;  //blank

    var sthiti1 = 0 ;  var sthiti2 = 0 ;  var chale_chalo = 1 ;
 
    var max_text_size = 6000;


    while ( chale_chalo == 1 ) 
    {
     sthiti1 = sthiti2 ;

     if ( sthiti2 < ( text_size - max_text_size ) )  
     { 
      sthiti2 +=  max_text_size ;
	  while ( (herotext.charAt( sthiti2 ) != '\n')&(herotext.charAt( sthiti2 ) != '\t')&(herotext.charAt( sthiti2 ) != ' ') )   {sthiti2-- ;}
     } 
     else  { sthiti2 = text_size  ;  chale_chalo = 0 }

     var modified_substring = herotext.substring ( sthiti1, sthiti2 )  ;

//**********************************************************
//  Breaking part code over
//**********************************************************

	 Replace_Symbols( ) ;

    processed_text += modified_substring ;

    return processed_text  ;
   }


//**************************************************

function Replace_Symbols( )
   {

    // if string to be converted is non-blank then no need of any processing.
    if (modified_substring != "" )  
       {

// replace the two-byte nukta_varNa with corresponding one-byte nukta varNas.
modified_substring = modified_substring.replace ( /क़/g , "क़" )  ; 
modified_substring = modified_substring.replace ( /ख़‌/g , "ख़" )  ;
modified_substring = modified_substring.replace ( /ग़/g , "ग़" )  ;
modified_substring = modified_substring.replace ( /ज़/g , "ज़" )  ;
modified_substring = modified_substring.replace( 'ज' + '्' + '़' , 'ज़्' ) ;
modified_substring = modified_substring.replace ( /ड़/g , "ड़" )  ;
modified_substring = modified_substring.replace ( /ढ़/g , "ढ़" )  ;
modified_substring = modified_substring.replace ( /ऩ/g , "ऩ" )  ;
modified_substring = modified_substring.replace ( /फ़/g , "फ़" )  ;
modified_substring = modified_substring.replace ( /य़/g , "य़" )  ;
modified_substring = modified_substring.replace ( /ऱ/g , "ऱ" )  ;


//"िं",	"Ç" ,

// "ीं" ,	"È" ,

// "ीZ" ,	"Ê" ,
// "ैंZ" ,	"\›" ,
// "ैंZ" ,	"õ" ,
// "ंZ" ,	"±"  ,
// "Æ" ,	"र्f" ,
// "É" ,	"र्Ç" ,


// These two to avoid conversion of र् into Z.
modified_substring = modified_substring.replace ( /त्र्/g , "«" )  ; 
modified_substring = modified_substring.replace ( /श्र्/g , "Üz" )  ;
 
modified_substring = modified_substring.replace( /र्/g , "Z" ) ;

modified_substring = modified_substring.replace ( /«/g , "त्र्" )  ; 
modified_substring = modified_substring.replace ( /Üz/g , "श्र्" )  ; 

// following statements for adjusting postion of i maatraas.

modified_substring = modified_substring.replace( /िं/g , "Ç" ) ;
modified_substring = modified_substring.replace( /ि/g , "f" ) ;

modified_substring = modified_substring.replace( /([कखगघङचछजझञटठडड़ढढ़णतथदधनपफबभमयरलवशषसहक़ख़ग़ज़ड़ढ़फ़])([Çf])/g , "$2$1" ) ;

modified_substring = modified_substring.replace( /([कखगघङचछजझञटठडड़ढढ़णतथदधनपफबभमयरलवशषसहक़ख़ग़ज़ड़ढ़फ़])(्)([Çf])/g , "$3$1$2" ) ;

modified_substring = modified_substring.replace( /([कखगघङचछजझञटठडड़ढढ़णतथदधनपफबभमयरलवशषसहक़ख़ग़ज़ड़ढ़फ़])(्)([Çf])/g , "$3$1$2" ) ;

modified_substring = modified_substring.replace( /Zf/g , "Æ" ) ;
modified_substring = modified_substring.replace( /ZÇ/g , "É" ) ;


// **************

//following three statement for adjusting position of reph ie, half r .


modified_substring = modified_substring.replace( /Z([कखगघङचछजझञटठडढणतथदधनपफबभमयरलवशषसहक़ख़ग़ज़ड़ढ़फ़])([्])/g , "$1$2Z" ) ;

modified_substring = modified_substring.replace( /Z([कखगघङचछजझञटठडढणतथदधनपफबभमयरलवशषसहक़ख़ग़ज़ड़ढ़फ़])([्])/g , "$1$2Z" ) ;

modified_substring = modified_substring.replace( /Z([कखगघङचछजझञटठडढणतथदधनपफबभमयरलवशषसहक़ख़ग़ज़ड़ढ़फ़])([ाॅीुूृेैोौंँ]*)/g , "$1$2Z" ) ;

modified_substring = modified_substring.replace( /ीZ/g , "Ê" ) ;
modified_substring = modified_substring.replace( /ैंZ/g , "õ" ) ;
modified_substring = modified_substring.replace( /ंZ/g , "±" ) ;

/*

//rem changing व to क  and प to फ etc

modified_substring = modified_substring.replace( /क([ुूृॄेैं&ँ]*)/g , "ke$1À" );

modified_substring = modified_substring.replace( /क्र([ुूृॄेैं&ँ]*)/g , "ke´$1À" );

modified_substring = modified_substring.replace( /फ([ुूृॄेैं&ँ]*)/g , "He$1À" );

modified_substring = modified_substring.replace( /फ्र([ुूृॄेैं&ँ]*)/g , "He´$1À" );
*/

// Halanta after which there is no constant but space, hypen, comma or full-stop etc
modified_substring = modified_substring.replace ( /[्]([ \,\;\.।\n\-\:])/g , "~$1" ) ;	   


// Now substitute Roman symbols for corresponding Devanagari symbols given in array_one.

        for( input_symbol_idx = 0; input_symbol_idx < array_one_length; input_symbol_idx = input_symbol_idx + 2 )
           {
            idx = 0  ;  // index of the symbol being searched for replacement

            while (idx != -1 ) //whie-00
               {
                modified_substring = modified_substring.replace( array_one[ input_symbol_idx ] , array_one[input_symbol_idx + 1] )
                idx = modified_substring.indexOf( array_one[input_symbol_idx] )
               } // end of while-00 loop
           } // end of for loop

        } // end of IF  statement  meant to  supress processing of  blank  string.
		
modified_substring = modified_substring.replace( /Zks/g , "ksZ" ) ; 
modified_substring = modified_substring.replace( /~ Z/g , "Z~" ) ; 
modified_substring = modified_substring.replace( /Zk/g , "kZ" ) ; 

    } // end of the function  Replace_Symbols( )

  } // end of Convert_Unicode_to_Krutidev010 function