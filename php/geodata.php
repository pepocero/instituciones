<?php
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}





?>

<!-- Modal -->
<div class="modal fade" id="exampleModal" data-backdrop="static">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Seleccionar Ciudad</h1>
        <button type="button" class="btn-close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
	  	<p><span>Continente:</span> <select class="form-select" name="continent" id="continent" onchange="getplaces(this.value,&#39;country&#39;);">
						
		<option value="">Seleccionar</option><option value="6255146">Africa</option><option value="6255152">Antarctica</option><option value="6255147">Asia</option><option value="6255148">Europe</option><option value="6255149">North America</option><option value="6255151">Oceania</option><option value="6255150">South America</option></select>
						</p>
						
		<p><span>País:</span> <select class="form-select" name="country" id="country" onchange="getplaces(this.value,&#39;province&#39;);">
			<option value=""></option>						
			</select>
		</p>
						
		<p><span>Provincia:</span> <select class="form-select" name="province" id="province" onchange="getplaces(this.value,&#39;region&#39;)">
			<option value=""></option>
			</select>
		</p>
						
		<p><span>Region:</span> <select class="form-select" name="region" id="region" onchange="getplaces(this.value,&#39;city&#39;)">
			<option value=""></option>
			</select>
		</p>
						
		<p><span>Ciudad:</span> <select class="form-select" name="city" id="city">
			<option value=""></option></select>
		</p>
	  

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" data-dismiss="modal">Close</button>
        <button type="button" id="button_geomodal" value="modal_guardar" class="btn btn-primary" data-dismiss="modal" data-bs-dismiss="modal">Guardar Datos</button>
      </div>
    </div>
  </div>
</div><!-- Fin Modal -->




<script type="text/javascript" src="../js/cities/all.js" async="" crossorigin="anonymous"></script>


<script type="text/javascript" src="../js/cities/shCore.js"></script>



<script type="text/javascript" src="../js/cities/geodata-jsr-class.js"></script>

<script type="text/javascript">
var whos=null;
function getplaces(gid,src){	
	whos = src
	
//	var  request = "http://ws.geonames.org/childrenJSON?geonameId="+gid+"&callback=getLocation&style=long";
	var request = "http://www.geonames.org/childrenJSON?geonameId="+gid+"&callback=listPlaces&style=long";
	aObj = new JSONscriptRequest(request);
	aObj.buildScriptTag();
	aObj.addScriptTag();	
}

function listPlaces(jData){
	counts = jData.geonames.length<jData.totalResultsCount ? jData.geonames.length : jData.totalResultsCount
	who = document.getElementById(whos)
	who.options.length = 0;
	
	if(counts)who.options[who.options.length] = new Option('Select','')
	else who.options[who.options.length] = new Option('No Data Available','NULL')
			
	for(var i=0;i<counts;i++)
		who.options[who.options.length] = new Option(jData.geonames[i].name,jData.geonames[i].geonameId)

	delete jData;
	jData = null		
}

window.onload = function() { getplaces(6295630,'continent'); }
</script>






