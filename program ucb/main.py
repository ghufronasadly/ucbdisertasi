import numpy as np
import pandas as pd
import matplotlib.pyplot as plt
import os

# Baris sakti: mencari lokasi folder file mai.py secara otomatis
BASE_DIR = os.path.dirname(os.path.abspath(__file__))

# Gabungkan folder tersebut dengan nama file CSV
csv_path = os.path.join(BASE_DIR, 'Ads_CTR_Optimisation.csv')

try:
    if os.path.exists(csv_path):
        df = pd.read_csv(csv_path)
        print(df.head())
    else:
        print(f"File CSV tidak ada di lokasi: {csv_path}")
except Exception as e:
    print(f"Terjadi kesalahan: {e}")

import math

N = df.shape[0]
d = df.shape[1]
ads_selected = []
numbers_of_selections = [1] * d
sums_of_rewards = [0] * d
total_reward = 0

for n in range(N):
    ad = 0
    max_upper_bound = 0
    for i in range(d):
        average_reward = sums_of_rewards[i] / numbers_of_selections[i]
        delta_i = math.sqrt(3/2 * math.log(n+1) / numbers_of_selections[i])
        upper_bound = average_reward + delta_i
        if upper_bound > max_upper_bound:
            max_upper_bound = upper_bound
            ad = i
    ads_selected.append(ad)
    numbers_of_selections[ad] += 1
    reward = df.iloc[n, ad]
    sums_of_rewards[ad] += reward
    total_reward += reward
    print(sums_of_rewards)
plt.hist(ads_selected)
plt.title('Histogram of Research selections')
plt.xlabel('Research Computer')
plt.ylabel('Number of research direction by the algorithm')

from collections import Counter
Counter(ads_selected)