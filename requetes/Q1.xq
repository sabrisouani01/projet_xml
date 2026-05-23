<membres>
{
  for $m in doc("club")//membre
  let $cat := doc("club")//categorie[@id = $m/@categorieRef]
  return
  <membre id="{$m/@id}">
    <nomComplet>{data($m/prenom)} {data($m/nom)}</nomComplet>
    <email>{data($m/email)}</email>
    <categorie>{data($cat/@libelle)}</categorie>
  </membre>
}
</membres>