(: ================= Q1 ================= :)
(: ================= قائمة جميع الأعضاء مع فئاتهم ================= :)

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


(: ================= Q2 ================= :)
(: ================= قائمة المسابقات مرتبة حسب التاريخ ================= :)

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


(: ================= Q3 ================= :)
(: ================= حساب نقاط كل مشارك ================= :)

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


(: ================= Q4 ================= :)
(: ================= إيجاد الفائز في كل مسابقة ================= :)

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


(: ================= Q5 ================= :)
(: ================= أعضاء فئة معينة مرتبين أبجدياً ================= :)

declare variable $categorie := "Intelligence Artificielle";

<membres>
{
  for $m in doc("club")//membre
  let $cat := doc("club")//categorie[@id=$m/@categorieRef]
  where $cat/@libelle = $categorie
  order by $m/nom, $m/prenom
  return
  <membre>
    <nom>{data($m/nom)}</nom>
    <prenom>{data($m/prenom)}</prenom>
  </membre>
}
</membres>