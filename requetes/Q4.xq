<vainqueurs>
{
  for $c in doc("club")//concours/concours
  let $scores :=
    for $p in $c/participants/participant
    return (number($p/complexite) + number($p/tempsExecution)) * number($c/@coefficient)
  let $max := max($scores)
  return
  <concours>
    <titre>{data($c/titre)}</titre>
    {
      for $p in $c/participants/participant
      let $score := (number($p/complexite) + number($p/tempsExecution)) * number($c/@coefficient)
      where $score = $max
      let $m := doc("club")//membre[@id=$p/@membreRef]
      return
      <vainqueur>
        <nom>{data($m/nom)}</nom>
        <prenom>{data($m/prenom)}</prenom>
        <score>{format-number($score,"0.00")}</score>
      </vainqueur>
    }
  </concours>
}
</vainqueurs>