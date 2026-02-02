jQuery( document ).ready( function() {

  if(typeof wpLink == "undefined"){
    return;
  }

  jQuery( '#link-options' ).append( `
    <style>
      #wp-link-wrap.has-text-field .query-results {
          top: 15.9rem;
      }
    </style>
    <div>
      <label><span></span></label>
      <label><input type="checkbox" id="wpse-rel-nofollow"/>nofollow</label>
      <label>&nbsp;<input type="checkbox" id="wpse-rel-sponsored"/>sponsored</label>
      <label>&nbsp;<input type="checkbox" id="wpse-rel-ugc"/>ugc</label>
      <label>&nbsp;<input type="checkbox" id="wpse-rel-noreferrer"/>noreferrer</label>
    </div>
  `);

  //SOBREESCRIBIMOS LAS FUNCIONES CORRESPONDIENTES PARA MODO VISUAL Y MODO TEXTO

  //PARA MODO VISUAL (TMBN LA LLAMA EL MODO TEXTO)
  wpLink.getAttrs = function() {
      wpLink.correctURL();

      var $nofollow   = jQuery( '#wpse-rel-nofollow' );
      var $sponsored  = jQuery( '#wpse-rel-sponsored' );
      var $ugc        = jQuery( '#wpse-rel-ugc' );
      var $noreferrer = jQuery( '#wpse-rel-noreferrer' );

      var nofollow   = $nofollow.prop( 'checked' )   ? true : false;
      var sponsored  = $sponsored.prop( 'checked' )  ? true : false;
      var ugc        = $ugc.prop( 'checked' )        ? true : false;
      var noreferrer = $noreferrer.prop( 'checked' ) ? true : false;

      var $target = jQuery( '#wp-link-target' );
      var target  = $target.prop( 'checked' ) ? '_blank' : '';

      //COMPROBAMOS QUE SOLO SEA EL MODO VISUAL
      if (jQuery('#wp-content-wrap').hasClass('tmce-active')) {
        $nofollow.prop('checked',false);
        $sponsored.prop('checked',false);
        $ugc.prop('checked',false);
        $noreferrer.prop('checked',false);
        $target.prop('checked',false);
      }
    
      var rel = '';
    
      if ( target ) {
        rel += " noopener";
      }
    
      if (nofollow) {
        rel+= " nofollow"; 
      }
    
      if (sponsored) {
        rel+= " sponsored"; 
      }
    
      if (ugc) {
        rel+= " ugc"; 
      }
    
      if (noreferrer) {
        rel+= " noreferrer"; 
      }

      //EQUIVALENTE A LTRIM DE PHP
      rel = rel.replace(/^\s+/, '');

      var result = {
        rel: rel,
        href: jQuery.trim(jQuery('#wp-link-url').val())
      };
      
      if (target !== '') {
        result.target = target;
      }
          
      return result;
  }

  //PARA MODO TEXTO
  wpLink.buildHtml = function(attrs) {

      var $nofollow   = jQuery( '#wpse-rel-nofollow' );
      var $sponsored  = jQuery( '#wpse-rel-sponsored' );
      var $ugc        = jQuery( '#wpse-rel-ugc' );
      var $noreferrer = jQuery( '#wpse-rel-noreferrer' );

      var nofollow   = $nofollow.prop( 'checked' )   ? true : false;
      var sponsored  = $sponsored.prop( 'checked' )  ? true : false;
      var ugc        = $ugc.prop( 'checked' )        ? true : false;
      var noreferrer = $noreferrer.prop( 'checked' ) ? true : false;

      $nofollow.prop('checked',false);
      $sponsored.prop('checked',false);
      $ugc.prop('checked',false);
      $noreferrer.prop('checked',false);

      var $target = jQuery( '#wp-link-target' );
      // var target  = $target.prop( 'checked' ) ? '_blank' : '';
      $target.prop('checked',false);
    
      var rel = '';
    
      if ( attrs.target ) {
        rel += " noopener";
      }
    
      if (nofollow) {
        rel+= " nofollow"; 
      }
    
      if (sponsored) {
        rel+= " sponsored"; 
      }
    
      if (ugc) {
        rel+= " ugc"; 
      }
    
      if (noreferrer) {
        rel+= " noreferrer"; 
      }

      //EQUIVALENTE A LTRIM DE PHP
      rel = rel.replace(/^\s+/, '');
      
      var html = '<a href="' + attrs.href + '"';
      
      //EN ESTE CASO SIEMPRE REL TIENE VALOR POR EL PRIMER IF
      if(attrs.target){
        html += ' rel="'+rel+'" target="' + attrs.target + '"';
      }
      else if (rel!=''){
        html+= ' rel="'+rel+'"';
      }

      return html + '>';
  }
} );