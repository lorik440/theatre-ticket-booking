<fieldset class="payment">
<legend><?=tr('Mënyra e pagesës')?></legend>
<label><input type="radio" name="method" value="reserve" checked> <?=tr('Vetëm rezervim')?></label>
<label><input type="radio" name="method" value="demo"> <?=tr('Kartelë · Simulim')?></label>
<div class="card-demo">
<p><?=tr('Vetëm demonstrim. Të dhënat janë fiktive dhe nuk tërhiqen para.')?></p>
<div class="bank-card" aria-hidden="true">
<strong>◈ Skena</strong> <span>DEMO</span>
<i></i>
<div>•••• &nbsp;•••• &nbsp;•••• &nbsp;0000</div>
<span>12/30</span> ARTA DEMO
</div>
<div><?=tr('Numri i kartelës')?><output>0000 0000 0000 0000</output></div>
<div><?=tr('Emri në kartelë')?><output>ARTA DEMO</output></div>
<div class="card-dates">
<div><?=tr('Skadimi')?><output>12 / 30</output></div>
<div>CVV<output>•••</output></div>
</div>
</div>
</fieldset>
