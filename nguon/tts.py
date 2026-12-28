"""Chiet khau thanh toan som (TTS). Doi hang thang O DAY, roi chay tao.py va catalogue_fours.py.
Nguon: thong bao chu dau tu, ap dung thang 01/2027, muon nhat 25/01/2027."""
THANG='01/2027';HAN='25/01/2027'
# slug: [(nhom, nhom_en, {muc dong: giam})]
TTS={
'symphony-5':[('','',{'95%':'9%','70%':'2%'})],
'fours-tower':[('Tòa F2','Tower F2',{'95%':'10%','70%':'3,5%','50%':'1%'}),('Tòa F1, F5','Towers F1 and F5',{'95%':'8%','70%':'1,5%'})],
'spana-tower':[('','',{'95%':'5%'})],
'cora-tower':[('','',{'95%':'6,5%'})],
's-light-tower':[('','',{'95%':'8,5%','70%':'2%'})],
'sun-solar':[('','',{'95%':'8,5%','70%':'3%','50%':'1%'})]}
# rieng FourS F1, F5 cho can da ky thu tuc truoc 08/08/2026
F15_CU={'95%':'11,5%','70%':'4,5%','50%':'1%'}
# chua co trang tren web, giu lai de dung khi can
KHAC={'symphony-123-can-ho':{'95%':'8%'},'symphony-123-shop':{'95%':'10%','70%':'5%','50%':'3,5%'},'sonata':{'95%':'3%'},'panoma-shop':{'95%':'6%','70%':'1%'}}
EB={'fours-tower':'For tower F2 under the policy from 26/09/2026, supplemented 17/10/2026. Early payment offers cannot be combined.','symphony-5':'Under the December 2026 sales policy.','s-light-tower':'Under policy 01/SL from 9/7/2026 and the penthouse supplement from 17/8/2026.','spana-tower':'Under policy 05 in force from 28/12/2026.','cora-tower':'Under policy 06.1 in force from 21/08/2026.','sun-solar':'Under policy CSBH04 in force from 7/8/2026.'}
EN={}
def gan(BAI):
    for k,ds in TTS.items():
        b=BAI[k];cs=list(b['cs'])
        for n,ne,m in ds:
            t='Thanh toán sớm'+(f', {n[0].lower()+n[1:]}' if n else '');te='Early payment'+(f', {ne}' if ne else '')
            v=', '.join(f'đóng {a} giảm {c}' for a,c in m.items());v=v[0].upper()+v[1:]
            e=', '.join(f'pay {a}, save {c.replace(",",".")}' for a,c in m.items());e=e[0].upper()+e[1:]
            EN[t]=te;EN[v]=e;cs.append((t,v))
        b['cs']=cs
        o=b['cs_n']
        for x in (' Mức giảm khi trả sớm thay đổi theo đợt, bạn hỏi mức đang áp dụng.',' Mức giảm khi trả sớm thay đổi theo đợt.',' Mốc thanh toán sớm 95% trước 25/10/2026 đã qua, bạn hỏi mức đang áp dụng.'): o=o.replace(x,'')
        base=EB[k]
        EN[o+f' Mức giảm thanh toán sớm áp dụng tháng {THANG}, chậm nhất ngày {HAN}.']=base+f' Early payment savings apply in January 2027, no later than {HAN}.'
        b['cs_n']=o+f' Mức giảm thanh toán sớm áp dụng tháng {THANG}, chậm nhất ngày {HAN}.'
