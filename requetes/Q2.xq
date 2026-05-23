<concours>
{
  for $c in doc("club")//concours/concours
  let $cat := doc("club")//categorie[@id = $c/@categorieRef]
  order by $c/@date
  return
  <concours>
    <titre>{data($c/titre)}</titre>
    <date>{data($c/@date)}</date>
    <coefficient>{data($c/@coefficient)}</coefficient>
    <categorie>{data($cat/@libelle)}</categorie>
  </concours>
}
</concours>