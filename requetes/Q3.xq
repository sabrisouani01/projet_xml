<resultats>
{
  for $c in doc("club")//concours/concours
  return
  <concours>
    <titre>{data($c/titre)}</titre>
    {
      for $p in $c/participants/participant
      let $m := doc("club")//membre[@id = $p/@membreRef]
      let $score := (number($p/complexite) + number($p/tempsExecution)) * number($c/@coefficient)
      return
      <participant>
        <nom>{data($m/prenom)} {data($m/nom)}</nom>
        <complexite>{data($p/complexite)}</complexite>
        <tempsExecution>{data($p/tempsExecution)}</tempsExecution>
        <score>{format-number($score,"0.00")}</score>
      </participant>
    }
  </concours>
}
</resultats>